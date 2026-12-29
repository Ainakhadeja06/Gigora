<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;

class Payment extends BaseController
{
    public function __construct()
    {
        helper(['url', 'form']);
    }

    // Only the applicant who owns the application may submit bank details.
    private function applicantOnly()
    {
        if (!session()->get('user_id')) {
            return redirect()->to(site_url('login'));
        }
        if (session()->get('role') !== 'applicant') {
            return $this->response->setStatusCode(403)->setBody('Access denied.');
        }
        return null;
    }

    private function application(int $id): array
    {
        $row = db_connect()->table('applications a')
            ->join('jobs j', 'j.id = a.job_id')
            ->select('a.*, j.title AS job_title, j.company')
            ->where('a.id', $id)
            ->where('a.applicant_id', session()->get('user_id'))
            ->get()->getRowArray();

        if (!$row) {
            throw PageNotFoundException::forPageNotFound('Application not found.');
        }
        return $row;
    }

    private function ready(array $application): bool
    {
        return $application['status'] === 'Accepted' && $application['completed_at'] !== null;
    }

    public function form(int $id)
    {
        if ($guard = $this->applicantOnly()) return $guard;
        $application = $this->application($id);
        $back = site_url('my-applications/view/' . $id);
        if (!$this->ready($application)) {
            return redirect()->to($back)->with('errors', ['Payment details can only be submitted after job completion.']);
        }
        if (db_connect()->table('payment_details')->where('application_id', $id)->countAllResults() > 0) {
            return redirect()->to($back)->with('errors', ['Payment details have already been submitted.']);
        }

        return $this->response->setHeader('Cache-Control', 'private, no-store')
            ->setBody(view('payment/form', ['title' => 'Submit payment details', 'application' => $application]));
    }

    private function text(string $name): string
    {
        $value = $this->request->getPost($name);
        return is_string($value) ? trim($value) : '';
    }

    public function store(int $id)
    {
        if ($guard = $this->applicantOnly()) return $guard;
        $application = $this->application($id);
        $back = site_url('my-applications/view/' . $id);
        $form = site_url('my-applications/payment/' . $id);

        if (!$this->ready($application)) {
            return redirect()->to($back)->with('errors', ['Payment details can only be submitted after job completion.']);
        }

        $data = [
            'bank_name' => $this->text('bank_name'),
            'account_holder' => $this->text('account_holder'),
            'account_number' => $this->text('account_number'),
        ];

        // Validation failures do not store banking information in session flash data.
        $validation = service('validation');
        $validation->setRules([
            'bank_name' => 'required|max_length[100]',
            'account_holder' => 'required|max_length[120]',
        ]);
        if (!$validation->run(['bank_name' => $data['bank_name'], 'account_holder' => $data['account_holder']])) {
            return redirect()->to($form)->with('errors', ['Please enter a bank name and account holder name.']);
        }
        if (!preg_match('/\A[0-9]{6,20}\z/', $data['account_number'])) {
            return redirect()->to($form)->with('errors', ['Enter an account number containing 6 to 20 digits.']);
        }

        // Use CodeIgniter's authenticated encryption service. The binary ciphertext
        // is base64 encoded so it can be safely stored in a MySQL TEXT column.
        try {
            $encrypted = base64_encode(service('encrypter')->encrypt($data['account_number']));
        } catch (\Throwable $exception) {
            return redirect()->to($form)->with('errors', ['Payment encryption is not configured. Check the encryption key in .env.']);
        }

        $db = db_connect();
        $db->transBegin();
        try {
            $locked = $db->query(
                'SELECT id, status, completed_at FROM applications WHERE id = ? AND applicant_id = ? FOR UPDATE',
                [$id, session()->get('user_id')]
            )->getRowArray();
            if (!$locked || !$this->ready($locked)) {
                $db->transRollback();
                return redirect()->to($back)->with('errors', ['This application is not eligible for payment details.']);
            }
            if ($db->table('payment_details')->where('application_id', $id)->countAllResults() > 0) {
                $db->transRollback();
                return redirect()->to($back)->with('errors', ['Payment details have already been submitted.']);
            }
            $ok = $db->table('payment_details')->insert([
                'application_id' => $id,
                'bank_name' => $data['bank_name'],
                'account_holder' => $data['account_holder'],
                'account_number_encrypted' => $encrypted,
            ]);
            if (!$ok || !$db->transStatus()) {
                $db->transRollback();
                return redirect()->to($form)->with('errors', ['Unable to submit payment details. Try again.']);
            }
            $db->transCommit();
        } catch (DatabaseException $exception) {
            $db->transRollback();
            return redirect()->to($form)->with('errors', ['Unable to submit payment details. Try again.']);
        }

        return redirect()->to($back)->with('payment_success', $id);
    }
}
