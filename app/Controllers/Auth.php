<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Auth extends BaseController
{
    public function __construct()
    {
        helper(['url', 'form']);
    }

    // Read only text input; reject unexpected arrays or objects.
    private function field(string $name): string
    {
        $value = $this->request->getPost($name);
        return is_string($value) ? $value : '';
    }

    public function registerForm()
    {
        if (session()->get('user_id')) {
            return redirect()->to(site_url('dashboard'));
        }

        return view('auth/register', ['title' => 'Register']);
    }

    public function register()
    {
        if (session()->get('user_id')) {
            return redirect()->to(site_url('dashboard'));
        }

        $data = [
            'name' => trim($this->field('name')),
            'email' => strtolower(trim($this->field('email'))),
            'role' => $this->field('role'),
            'password' => $this->field('password'),
            'password_confirm' => $this->field('password_confirm'),
        ];

        // Never save passwords in flash data.
        $form = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
        ];

        $rules = [
            'name' => 'required|max_length[100]',
            'email' => 'required|valid_email|max_length[191]|is_unique[users.email]',
            'role' => 'required|in_list[applicant,employer]',
            'password' => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];

        $validation = service('validation');
        $validation->setRules($rules);
        if (!$validation->run($data)) {
            return redirect()->to(site_url('register'))
                ->with('errors', $validation->getErrors())->with('form', $form);
        }
        if (strlen($data['password']) > 72 || str_contains($data['password'], chr(0))) {
            return redirect()->to(site_url('register'))
                ->with('errors', ['Choose a password between 8 and 72 bytes.'])
                ->with('form', $form);
        }

        $users = new UserModel();

        try {
            $id = $users->insert([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ]);
        } catch (DatabaseException $exception) {
            // A unique email constraint also protects against duplicate submissions.
            $id = false;
        }

        if (!$id) {
            return redirect()->to(site_url('register'))
                ->with('errors', ['Registration failed. Check that the email is not already registered.'])
                ->with('form', $form);
        }

        $this->startLogin([
            'id' => $id, 'name' => $data['name'], 'role' => $data['role'],
        ]);

        return redirect()->to(site_url('dashboard'))
            ->with('success', 'Your Gigora account has been created.');
    }

    public function loginForm()
    {
        if (session()->get('user_id')) {
            return redirect()->to(site_url('dashboard'));
        }

        return view('auth/login', ['title' => 'Log in']);
    }

    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to(site_url('dashboard'));
        }

        $email = strtolower(trim($this->field('email')));
        $password = $this->field('password');

        $validation = service('validation');
        $validation->setRules([
            'email' => 'required|valid_email|max_length[191]',
            'password' => 'required|max_length[72]',
        ]);

        if (!$validation->run(['email' => $email, 'password' => $password])) {
            return redirect()->to(site_url('login'))
                ->with('errors', ['Please enter a valid email and password.'])
                ->with('form', ['email' => $email]);
        }

        if (strlen($password) > 72 || str_contains($password, chr(0))) {
            return redirect()->to(site_url('login'))
                ->with('errors', ['Invalid email or password.']);
        }

        // Allow at most 10 login attempts per minute per IP address.
        $key = 'gigora-login-' . hash('sha256', $this->request->getIPAddress());
        if (!service('throttler')->check($key, 10, 60)) {
            return redirect()->to(site_url('login'))
                ->with('errors', ['Too many login attempts. Try again in a minute.']);
        }

        $users = new UserModel();
        $user = $users->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->to(site_url('login'))
                ->with('errors', ['Invalid email or password.'])
                ->with('form', ['email' => $email]);
        }

        $this->startLogin($user);

        return redirect()->to(site_url('dashboard'))
            ->with('success', 'You have logged in.');
    }

    private function startLogin(array $user): void
    {
        // Prevent session fixation. Role and user ID come from the database.
        session()->regenerate(true);
        session()->set([
            'user_id' => (int) $user['id'],
            'user_name' => $user['name'],
            'role' => $user['role'],
        ]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login'));
    }
}
