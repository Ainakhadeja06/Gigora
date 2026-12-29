<?php

namespace App\Controllers;

use App\Models\JobModel;

class Home extends BaseController
{
    public function __construct()
    {
        helper('url');
    }

    // Show actual available jobs from the database on the homepage.
    public function index()
    {
        $model = new JobModel();
        $jobs = $model->where('application_deadline >=', date('Y-m-d'))
            ->where('work_date >=', date('Y-m-d'))
            ->orderBy('id', 'DESC')->findAll(6);
        $totalJobs = (new JobModel())->where('application_deadline >=', date('Y-m-d'))
            ->where('work_date >=', date('Y-m-d'))->countAllResults();
        return view('home', ['title' => 'Home', 'jobs' => $jobs, 'totalJobs' => $totalJobs]);
    }

    public function dashboard()
    {
        if (!session()->get('user_id')) {
            return redirect()->to(site_url('login'));
        }

        $db = db_connect();
        $userId = (int) session()->get('user_id');
        $employer = session()->get('role') === 'employer';

        // Dashboard totals are scoped to the signed-in user's records.
        if ($employer) {
            $totalJobs = $db->table('jobs')->where('employer_id', $userId)->countAllResults();
            $applicationCount = $db->table('applications a')->join('jobs j', 'j.id = a.job_id')
                ->where('j.employer_id', $userId)->countAllResults();
            $pending = $db->table('applications a')->join('jobs j', 'j.id = a.job_id')
                ->where('j.employer_id', $userId)->where('a.status', 'Pending')->countAllResults();
            $completed = $db->table('applications a')->join('jobs j', 'j.id = a.job_id')
                ->where('j.employer_id', $userId)->where('a.completed_at IS NOT NULL', null, false)->countAllResults();
            $stats = [
                ['label' => 'Your job listings', 'value' => $totalJobs],
                ['label' => 'Applications received', 'value' => $applicationCount],
                ['label' => 'Pending review', 'value' => $pending],
                ['label' => 'Jobs completed', 'value' => $completed],
            ];
            $recent = $db->table('applications a')->join('jobs j', 'j.id = a.job_id')
                ->join('users u', 'u.id = a.applicant_id')
                ->select('a.id, a.status, a.completed_at, j.title AS job_title, j.company, u.name AS applicant_name')
                ->where('j.employer_id', $userId)->orderBy('a.id', 'DESC')->limit(4)->get()->getResultArray();
        } else {
            $total = $db->table('applications')->where('applicant_id', $userId)->countAllResults();
            $pending = $db->table('applications')->where('applicant_id', $userId)->where('status', 'Pending')->countAllResults();
            $accepted = $db->table('applications')->where('applicant_id', $userId)->where('status', 'Accepted')->countAllResults();
            $completed = $db->table('applications')->where('applicant_id', $userId)
                ->where('completed_at IS NOT NULL', null, false)->countAllResults();
            $stats = [
                ['label' => 'Applications submitted', 'value' => $total],
                ['label' => 'Pending review', 'value' => $pending],
                ['label' => 'Accepted', 'value' => $accepted],
                ['label' => 'Jobs completed', 'value' => $completed],
            ];
            $recent = $db->table('applications a')->join('jobs j', 'j.id = a.job_id')
                ->select('a.id, a.status, a.completed_at, j.title AS job_title, j.company')
                ->where('a.applicant_id', $userId)->orderBy('a.id', 'DESC')->limit(4)->get()->getResultArray();
        }

        return $this->response->setHeader('Cache-Control', 'private, no-store')
            ->setBody(view('dashboard', compact('employer', 'stats', 'recent') + ['title' => 'Dashboard']));
    }
}
