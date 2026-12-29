<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;

class Applications extends BaseController
{
    private const STATUSES = ['Pending', 'Accepted', 'Rejected', 'On Hold'];

    public function __construct()
    {
        helper(['url', 'form']);
    }

    private function requireRole(string $role)
    {
        if (!session()->get('user_id')) {
            return redirect()->to(site_url('login'));
        }
        if (session()->get('role') !== $role) {
            return $this->response->setStatusCode(403)->setBody('Access denied.');
        }
        return null;
    }

    // Create a new application without personal verification or payment information.
    // Lock the job before checking its dates and duplicates (same lock order as job CRUD).
    public function apply(int $jobId)
    {
        if ($guard = $this->requireRole('applicant')) return $guard;

        $db = db_connect();
        $back = site_url('jobs/view/' . $jobId);
        $db->transBegin();
        try {
            $job = $db->query('SELECT * FROM jobs WHERE id = ? FOR UPDATE', [$jobId])->getRowArray();
            if (!$job) {
                $db->transRollback();
                throw PageNotFoundException::forPageNotFound('Job not found.');
            }
            if ($job['application_deadline'] < date('Y-m-d') || $job['work_date'] < date('Y-m-d')) {
                $db->transRollback();
                return redirect()->to($back)->with('errors', ['Applications for this job are closed.']);
            }
            $existing = $db->table('applications')->where('job_id', $jobId)
                ->where('applicant_id', session()->get('user_id'))->get()->getRowArray();
            if ($existing) {
                $db->transRollback();
                return redirect()->to(site_url('my-applications/view/' . $existing['id']))
                    ->with('errors', ['You have already applied for this job.']);
            }
            $ok = $db->table('applications')->insert([
                'job_id' => $jobId,
                'applicant_id' => (int) session()->get('user_id'),
                'status' => 'Pending',
            ]);
            if (!$ok || !$db->transStatus()) {
                $db->transRollback();
                return redirect()->to($back)->with('errors', ['Unable to submit the application. Please try again.']);
            }
            $id = (int) $db->insertID();
            $db->transCommit();
        } catch (DatabaseException $exception) {
            $db->transRollback();
            return redirect()->to($back)->with('errors', ['Unable to submit the application. Please try again.']);
        }

        return redirect()->to(site_url('my-applications/view/' . $id))
            ->with('success', 'Application submitted successfully.');
    }

    // Join the four key pieces of information needed for both role-specific views.
    private function baseQuery()
    {
        return db_connect()->table('applications a')
            ->join('jobs j', 'j.id = a.job_id')
            ->join('users u', 'u.id = a.applicant_id')
            ->select('a.*, j.title AS job_title, j.company, j.location, j.work_date, j.pay_amount, j.pay_basis, j.employer_id, u.name AS applicant_name, u.email AS applicant_email');
    }

    private function scopedQuery(bool $employer)
    {
        if ($employer) {
            return $this->baseQuery()->where('j.employer_id', session()->get('user_id'));
        }
        return $this->baseQuery()->where('a.applicant_id', session()->get('user_id'));
    }

    private function inputQuery(string $name): string
    {
        $value = $this->request->getGet($name);
        return is_string($value) ? trim($value) : '';
    }

    private function filteredQuery(bool $employer, string $keyword, string $status)
    {
        $query = $this->scopedQuery($employer);
        if ($keyword !== '') {
            $query->groupStart()->like('j.title', $keyword)->orLike('j.company', $keyword);
            if ($employer) $query->orLike('u.name', $keyword);
            $query->groupEnd();
        }
        if (in_array($status, self::STATUSES, true)) {
            $query->where('a.status', $status);
        }
        return $query->orderBy('a.id', 'DESC');
    }

    private function listView(bool $employer)
    {
        $keyword = $this->inputQuery('q');
        $status = $this->inputQuery('status');
        $applications = $this->filteredQuery($employer, $keyword, $status)->get()->getResultArray();
        $statuses = self::STATUSES;
        $title = $employer ? 'Review applications' : 'My applications';
        return $this->response->setHeader('Cache-Control','private, no-store')
            ->setBody(view('applications/list', compact('applications', 'keyword', 'status', 'statuses', 'title', 'employer')));
    }

    // Generate the actual downloadable PDF, respecting the employer's current filters.
    public function export()
    {
        if ($guard = $this->requireRole('employer')) return $guard;

        $loader = APPPATH . 'ThirdParty/dompdf/autoload.inc.php';
        if (!is_file($loader)) {
            return redirect()->to(site_url('employer/applications'))->with('errors',
                ['Dompdf is not installed. Place the packaged release inside app/ThirdParty/dompdf.']);
        }
        require_once $loader;
        if (!class_exists(\Dompdf\Dompdf::class)) {
            return redirect()->to(site_url('employer/applications'))->with('errors',
                ['The Dompdf package is incomplete. Use its official packaged release, not the source code ZIP.']);
        }

        $keyword = $this->inputQuery('q');
        $status = $this->inputQuery('status');
        if (!in_array($status, self::STATUSES, true)) $status = '';
        $applications = $this->filteredQuery(true, $keyword, $status)->get()->getResultArray();

        // Only plain, escaped text is rendered. No bank information or remote assets.
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isPhpEnabled', false);
        $pdf = new \Dompdf\Dompdf($options);
        $pdf->loadHtml(view('pdf/applications', compact('applications', 'keyword', 'status')), 'UTF-8');
        $pdf->setPaper('A4', 'landscape');
        $pdf->render();

        return $this->response->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="gigora-applications.pdf"')
            ->setHeader('Cache-Control', 'private, no-store')
            ->setBody($pdf->output());
    }

    public function mine()
    {
        if ($guard = $this->requireRole('applicant')) return $guard;
        return $this->listView(false);
    }

    public function review()
    {
        if ($guard = $this->requireRole('employer')) return $guard;
        return $this->listView(true);
    }

    private function detailView(int $id, bool $employer)
    {
        $application = $this->scopedQuery($employer)->where('a.id', $id)->get()->getRowArray();
        if (!$application) {
            throw PageNotFoundException::forPageNotFound('Application not found.');
        }
        // Payment data is visible only on the owning employer's completed-application detail.
        // Applicants see the submitted indicator only. No payment data enters the list or PDF.
        $paymentSubmitted = false;
        $payment = null;
        $paymentError = false;
        if ($application['status'] === 'Accepted' && $application['completed_at'] !== null) {
            $db = db_connect();
            if ($employer) {
                $record = $db->table('payment_details')->where('application_id', $id)->get()->getRowArray();
                $paymentSubmitted = $record !== null;
                if ($record) {
                    try {
                        $ciphertext = base64_decode($record['account_number_encrypted'], true);
                        if ($ciphertext === false) throw new \RuntimeException('Invalid ciphertext.');
                        $payment = [
                            'bank_name' => $record['bank_name'],
                            'account_holder' => $record['account_holder'],
                            'account_number' => service('encrypter')->decrypt($ciphertext),
                        ];
                    } catch (\Throwable $exception) {
                        $paymentError = true;
                    }
                }
            } else {
                $paymentSubmitted = $db->table('payment_details')->where('application_id', $id)->countAllResults() > 0;
            }
        }

        $statuses = self::STATUSES;
        $title = 'Application details';
        return $this->response->setHeader('Cache-Control','private, no-store')
            ->setBody(view('applications/detail', compact('application', 'statuses', 'title', 'employer', 'paymentSubmitted', 'payment', 'paymentError')));
    }

    public function myDetail(int $id)
    {
        if ($guard = $this->requireRole('applicant')) return $guard;
        return $this->detailView($id, false);
    }

    public function reviewDetail(int $id)
    {
        if ($guard = $this->requireRole('employer')) return $guard;
        return $this->detailView($id, true);
    }

    // Only employers who own the job may change its application status.
    public function updateStatus(int $id)
    {
        if ($guard = $this->requireRole('employer')) return $guard;
        $status = $this->request->getPost('status');
        if (!in_array($status, self::STATUSES, true)) {
            return redirect()->to(site_url('employer/applications/view/' . $id))
                ->with('errors', ['Select a valid application status.']);
        }
        return $this->changeApplication($id, $status);
    }

    // Job completion is independent of the four application statuses.
    public function complete(int $id)
    {
        if ($guard = $this->requireRole('employer')) return $guard;
        return $this->changeApplication($id, null);
    }

    // A non-null status changes the selection decision. Null confirms completed work.
    // Lock the job first, then the application to coordinate with job editing/deletion.
    private function changeApplication(int $id, ?string $status)
    {
        $entry = $this->scopedQuery(true)->where('a.id', $id)->get()->getRowArray();
        if (!$entry) {
            throw PageNotFoundException::forPageNotFound('Application not found.');
        }

        $db = db_connect();
        $back = site_url('employer/applications/view/' . $id);
        $db->transBegin();
        try {
            $job = $db->query('SELECT id, work_date FROM jobs WHERE id = ? AND employer_id = ? FOR UPDATE',
                [$entry['job_id'], session()->get('user_id')])->getRowArray();
            $application = $db->query('SELECT * FROM applications WHERE id = ? AND job_id = ? FOR UPDATE',
                [$id, $entry['job_id']])->getRowArray();

            if (!$job || !$application) {
                $db->transRollback();
                throw PageNotFoundException::forPageNotFound('Application not found.');
            }
            if ($application['completed_at'] !== null) {
                $db->transRollback();
                return redirect()->to($back)->with('errors', ['Completed applications cannot be changed.']);
            }

            if ($status === null) {
                if ($application['status'] !== 'Accepted') {
                    $db->transRollback();
                    return redirect()->to($back)->with('errors', ['Only accepted applicants can complete a job.']);
                }
                if ($job['work_date'] > date('Y-m-d')) {
                    $db->transRollback();
                    return redirect()->to($back)->with('errors', ['Completion cannot be confirmed before the work date.']);
                }
                $data = ['completed_at' => date('Y-m-d H:i:s')];
                $message = 'Job completion confirmed.';
            } else {
                $data = ['status' => $status];
                $message = 'Application status updated.';
            }

            $ok = $db->table('applications')->where('id', $id)->update($data);
            if (!$ok || !$db->transStatus()) {
                $db->transRollback();
                return redirect()->to($back)->with('errors', ['Unable to update the application.']);
            }
            $db->transCommit();
        } catch (DatabaseException $exception) {
            $db->transRollback();
            return redirect()->to($back)->with('errors', ['Unable to update the application.']);
        }
        return redirect()->to($back)->with('success', $message);
    }
}
