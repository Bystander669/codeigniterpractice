<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        helper(['form']);

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'first_name' => 'required|min_length[2]|max_length[50]',
                'last_name'  => 'required|min_length[2]|max_length[50]',
                'username'   => 'required|min_length[3]|max_length[20]|is_unique[users.username]',
                'password'   => 'required|min_length[3]',
            ];

            if (!$this->validate($rules)) {
                // ❌ Validation failed
                return view('auth/register', [
                    'validation' => $this->validator,
                ]);
            }

            $userModel = new UserModel();
            $data = $this->request->getPost();

            // Hash password
            $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
            unset($data['password']);

            // Save user
            if ($userModel->save($data)) {
                session()->setFlashdata('success', 'Registration successful! You can now log in.');
                return redirect()->to('/login');
            } else {
                session()->setFlashdata('error', 'Registration failed. Please try again.');
                return redirect()->back()->withInput();
            }
        }

        return view('auth/register');
    }

    public function login()
    {
        helper(['form']);

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'username' => 'required',
                'password' => 'required',
            ];

            if (!$this->validate($rules)) {
                // ❌ Validation failed
                return view('auth/login', [
                    'validation' => $this->validator,
                ]);
            }

            $userModel = new UserModel();
            $data = $this->request->getPost();

            $username = $data['username'];
            $password = $data['password'];

            $user = $userModel->where('username', $username)->first();

            if ($user && password_verify($password, $user['password_hash'])) {
                // ✅ Set session data
                session()->set([
                    'user_id'    => $user['id'],
                    'username'   => $user['username'],
                    'role'       => $user['role'] ?? 'user',
                    'isLoggedIn' => true,
                ]);

                session()->setFlashdata('success', 'Welcome back, ' . esc($user['username']) . '!');

                // ✅ Redirect based on role
                if ($user['role'] === 'admin') {
                    return redirect()->to('/admin/users');
                } else {
                    return redirect()->to('/');
                }
            } else {
                session()->setFlashdata('error', 'Invalid username or password.');
                return redirect()->to('/login')->withInput();
            }
        }

        return view('auth/login');
    }


    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/');
    }
}
