<?php

namespace App\Controllers;

class User extends BaseController
{
    public function edit($encryptedId)
    {
        $encrypter = service('encrypter');
        $decryptedId = $encrypter->decrypt(hex2bin($encryptedId));

        helper('form');
        $userModel = new \App\Models\UserModel();
        $session = session();

        // Get logged-in user info
        $loggedInUserId = $session->get('user_id');
        $loggedInUserRole = $session->get('role');

        // Fetch user being edited
        $user = $userModel->find($decryptedId);
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User not found');
        }

        // 🚫 Restrict access: only admins or the same user can edit
        if ($loggedInUserRole !== 'admin' && $loggedInUserId != $decryptedId) {
            session()->setFlashdata('error', 'You are not authorized to view this page.');
            return redirect()->to('/');
        }

        // Handle form submission
        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'username'   => "required|min_length[3]|max_length[50]|is_unique[users.username,id,{$decryptedId}]",
                'first_name' => 'required|min_length[2]|max_length[50]',
                'last_name'  => 'required|min_length[2]|max_length[50]',
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
            }

            $data = [
                'username'   => $this->request->getPost('username'),
                'first_name' => $this->request->getPost('first_name'),
                'last_name'  => $this->request->getPost('last_name'),
            ];

            if ($userModel->update($decryptedId, $data)) {
                $session->setFlashdata('success', 'User details updated successfully!');

                // ✅ Update session if user edited themselves
                if ($loggedInUserId == $decryptedId) {
                    $session->set('username', $data['username']);
                }

                // ✅ FIXED: Redirect with encrypted ID
                return redirect()->to(base_url('user/details/' . $encryptedId));
            } else {
                $session->setFlashdata('error', 'Failed to update user details.');
            }
        }

        // ✅ FIXED: Pass encrypted ID to view for form action
        return view('user/details', [
            'user' => $user,
            'encryptedId' => $encryptedId
        ]);
    }

    public function posts($encrypted_id)
    {
        helper('text');
        $encrypter = service('encrypter');
        $postModel = new \App\Models\PostModel();
        $likeModel = new \App\Models\LikeModel();

        try {
            $user_id = $encrypter->decrypt(hex2bin($encrypted_id));
        } catch (\Exception $e) {
            return redirect()->to('/')->with('error', 'Invalid user ID.');
        }

        // Make sure user can only see their own posts
        if ($user_id != session()->get('user_id')) {
            return redirect()->to('/')->with('error', 'Access denied.');
        }

        $data['posts'] = $postModel
            ->select('posts.*, users.username')
            ->join('users', 'users.id = posts.user_id')
            ->where('posts.user_id', $user_id)
            ->orderBy('posts.created_at', 'DESC')
            ->findAll();

        foreach ($data['posts'] as &$post) {
            $post['like_count'] = $likeModel
                ->where('post_id', $post['id'])
                ->countAllResults();

            $post['encrypted_id'] = bin2hex($encrypter->encrypt($post['id']));
        }

        return view('user/posts', $data);
    }
}
