<?php

namespace App\Controllers;

use App\Models\JobModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;

class Jobs extends BaseController
{
    private JobModel $jobs;

    public function __construct()
    {
        helper(['url', 'form']);
        $this->jobs = new JobModel();
    }

    // Only employers may create, update or delete their own listings.
    private function employerOnly()
    {
        if (!session()->get('user_id')) {
            return redirect()->to(site_url('login'));
        }
        if (session()->get('role') !== 'employer') {
            return $this->response->setStatusCode(403)->setBody('Only employers can manage jobs.');
        }
        return null;
    }

    private function ownedJob(int $id): array
    {
        $job = $this->jobs->where('employer_id', session()->get('user_id'))->find($id);
        if (!$job) {
            throw PageNotFoundException::forPageNotFound('Job not found.');
        }
        return $job;
    }

    private function filterValue(string $key): string
    {
        $value = $this->request->getGet($key);
        return is_string($value) ? trim($value) : '';
    }

    // Query builder escapes search values. Both filters are optional.
    private function search(JobModel $query, string $keyword, string $type): JobModel
    {
        if ($keyword !== '') {
            $query->groupStart()
                ->like('title', $keyword)
                ->orLike('company', $keyword)
                ->orLike('location', $keyword)
                ->groupEnd();
        }
        if (in_array($type, ['Gig', 'Part-time'], true)) {
            $query->where('job_type', $type);
        }
        return $query;
    }

    // Read all available jobs (public).
    public function index()
    {
        $keyword = $this->filterValue('q');
        $type = $this->filterValue('type');
        $query = $this->jobs
            ->where('application_deadline >=', date('Y-m-d'))
            ->where('work_date >=', date('Y-m-d'));
        $jobs = $this->search($query, $keyword, $type)->orderBy('id', 'DESC')->findAll();
        return view('jobs/index', compact('jobs', 'keyword', 'type') + ['title' => 'Find jobs']);
    }

    // Read one job record. Expired jobs remain viewable by direct link.
    public function show(int $id)
    {
        $job = $this->jobs->find($id);
        if (!$job) {
            throw PageNotFoundException::forPageNotFound('Job not found.');
        }
        $open = $job['application_deadline'] >= date('Y-m-d') && $job['work_date'] >= date('Y-m-d');
        $owner = (int) session()->get('user_id') === (int) $job['employer_id']
            && session()->get('role') === 'employer';
        $application = null;
        if (session()->get('user_id') && session()->get('role') === 'applicant') {
            $application = db_connect()->table('applications')->where('job_id', $id)
                ->where('applicant_id', session()->get('user_id'))->get()->getRowArray();
        }
        return view('jobs/show', compact('job', 'open', 'owner', 'application') + ['title' => $job['title']]);
    }

    // Read all jobs owned by the signed-in employer.
    public function manage()
    {
        if ($guard = $this->employerOnly()) return $guard;

        $keyword = $this->filterValue('q');
        $type = $this->filterValue('type');
        $query = $this->jobs->where('employer_id', session()->get('user_id'));
        $jobs = $this->search($query, $keyword, $type)->orderBy('id', 'DESC')->findAll();
        return view('jobs/manage', compact('jobs', 'keyword', 'type') + ['title' => 'Manage jobs']);
    }

    public function createForm()
    {
        if ($guard = $this->employerOnly()) return $guard;
        return view('jobs/form', ['title' => 'Post a job', 'job' => null]);
    }

    public function editForm(int $id)
    {
        if ($guard = $this->employerOnly()) return $guard;
        return view('jobs/form', ['title' => 'Edit job', 'job' => $this->ownedJob($id)]);
    }

    // Whitelist form data; employer ID always comes from the session, never the form.
    private function formData(): array
    {
        $data = [];
        foreach (['title', 'company', 'job_type', 'location', 'description',
                  'pay_amount', 'pay_basis', 'work_date', 'application_deadline'] as $field) {
            $value = $this->request->getPost($field);
            $data[$field] = is_string($value) ? trim($value) : '';
        }
        return $data;
    }

    private function formErrors(array $data, bool $creating): array
    {
        $validation = service('validation');
        $validation->setRules([
            'title' => 'required|max_length[150]',
            'company' => 'required|max_length[120]',
            'job_type' => 'required|in_list[Gig,Part-time]',
            'location' => 'required|max_length[150]',
            'description' => 'required|max_length[5000]',
            'pay_amount' => 'required|regex_match[/^[0-9]{1,8}(\.[0-9]{1,2})?$/]',
            'pay_basis' => 'required|in_list[hour,day,job]',
            'work_date' => 'required|valid_date[Y-m-d]',
            'application_deadline' => 'required|valid_date[Y-m-d]',
        ]);

        if (!$validation->run($data)) {
            return $validation->getErrors();
        }
        $errors = [];
        if ((float) $data['pay_amount'] <= 0) {
            $errors[] = 'Pay amount must be greater than RM 0.';
        }
        if ($data['application_deadline'] > $data['work_date']) {
            $errors[] = 'The application deadline must be on or before the work date.';
        }
        if ($creating && ($data['work_date'] < date('Y-m-d') || $data['application_deadline'] < date('Y-m-d'))) {
            $errors[] = 'The work date and application deadline cannot be in the past.';
        }
        return $errors;
    }

    // Create job.
    public function store()
    {
        if ($guard = $this->employerOnly()) return $guard;

        $data = $this->formData();
        $errors = $this->formErrors($data, true);
        if ($errors) {
            return redirect()->to(site_url('employer/jobs/create'))
                ->with('errors', $errors)->with('job_form', $data);
        }

        $data['employer_id'] = (int) session()->get('user_id');
        if (!$this->jobs->insert($data)) {
            return redirect()->to(site_url('employer/jobs/create'))
                ->with('errors', ['Unable to create the job. Try again.'])->with('job_form', $data);
        }

        return redirect()->to(site_url('employer/jobs'))->with('success', 'Job posted successfully.');
    }

    // Update an owned job. Protect terms that accepted applicants have agreed to.
    public function update(int $id)
    {
        if ($guard = $this->employerOnly()) return $guard;
        $this->ownedJob($id);

        $data = $this->formData();
        $errors = $this->formErrors($data, false);
        if ($errors) {
            return redirect()->to(site_url('employer/jobs/edit/' . $id))
                ->with('errors', $errors)->with('job_form', $data);
        }

        $db = db_connect();
        $db->transBegin();
        try {
            $job = $db->query('SELECT id FROM jobs WHERE id = ? AND employer_id = ? FOR UPDATE',
                [$id, session()->get('user_id')])->getRowArray();
            if (!$job) {
                $db->transRollback();
                throw PageNotFoundException::forPageNotFound('Job not found.');
            }
            $accepted = $db->table('applications')->where('job_id', $id)->where('status', 'Accepted')->countAllResults();
            if ($accepted > 0) {
                $db->transRollback();
                return redirect()->to(site_url('employer/jobs'))->with('errors', ['A job with an accepted applicant cannot be edited.']);
            }
            $data['updated_at'] = date('Y-m-d H:i:s');
            $ok = $db->table('jobs')->where('id', $id)->where('employer_id', session()->get('user_id'))->update($data);
            if (!$ok || !$db->transStatus()) {
                $db->transRollback();
                return redirect()->to(site_url('employer/jobs'))->with('errors', ['Unable to update the job.']);
            }
            $db->transCommit();
        } catch (DatabaseException $exception) {
            $db->transRollback();
            return redirect()->to(site_url('employer/jobs'))->with('errors', ['Unable to update the job.']);
        }

        return redirect()->to(site_url('employer/jobs'))->with('success', 'Job updated successfully.');
    }

    // Delete an owned job only when it has no applications, keeping application history safe.
    public function delete(int $id)
    {
        if ($guard = $this->employerOnly()) return $guard;
        $this->ownedJob($id);

        $db = db_connect();
        $db->transBegin();
        try {
            $job = $db->query('SELECT id FROM jobs WHERE id = ? AND employer_id = ? FOR UPDATE',
                [$id, session()->get('user_id')])->getRowArray();
            if (!$job) {
                $db->transRollback();
                throw PageNotFoundException::forPageNotFound('Job not found.');
            }
            $count = $db->table('applications')->where('job_id', $id)->countAllResults();
            if ($count > 0) {
                $db->transRollback();
                return redirect()->to(site_url('employer/jobs'))->with('errors', ['This job already has applications and cannot be deleted.']);
            }
            $ok = $db->table('jobs')->where('id', $id)->where('employer_id', session()->get('user_id'))->delete();
            if (!$ok || !$db->transStatus()) {
                $db->transRollback();
                return redirect()->to(site_url('employer/jobs'))->with('errors', ['Unable to delete the job.']);
            }
            $db->transCommit();
        } catch (DatabaseException $exception) {
            $db->transRollback();
            return redirect()->to(site_url('employer/jobs'))->with('errors', ['Unable to delete the job.']);
        }
        return redirect()->to(site_url('employer/jobs'))->with('success', 'Job deleted successfully.');
    }
}
