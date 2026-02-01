<?php

namespace App\Controllers;


class Post extends BaseController
{
    public function add()
    {
        helper('form');

        if ($this->request->getMethod() === 'POST') {
            $postModel = new \App\Models\PostModel();

            $rules = [
                'title'   => 'required|min_length[3]',
                'content' => 'required|min_length[5]'
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', $this->validator->listErrors());
            }

            $data = array_merge(
                ['user_id' => session()->get('user_id')],
                $this->request->getPost()
            );

            if ($postModel->insert($data)) {
                session()->setFlashdata('success', 'Post added successfully!');
                return redirect()->to('/');
            } else {
                session()->setFlashdata('error', 'Failed to add post.');
                return redirect()->back();
            }
        }

        return view('post/add');
    }

    public function edit($id)
    {

        // Load the encrypter service   
        $encrypter = service('encrypter');
        $decryptedId = $encrypter->decrypt(hex2bin($id));
        $id = $decryptedId;

        helper('form');
        $postModel = new \App\Models\PostModel();
        $post = $postModel->find($id);

        if (! $post) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Post not found');
        }

        // Handle POST (update form submission)
        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'title'   => 'required|min_length[3]',
                'content' => 'required|min_length[5]'
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', $this->validator->listErrors());
            }

            $data = [
                'title'   => $this->request->getPost('title'),
                'content' => $this->request->getPost('content'),
            ];

            if ($postModel->update($id, $data)) {
                session()->setFlashdata('success', 'Post updated successfully!');
                return redirect()->to('/');
            } else {
                session()->setFlashdata('error', 'Failed to update post.');
                return redirect()->back();
            }
        }

        $encryptedId = bin2hex($encrypter->encrypt($id));

        return view('post/edit', [
            'post' => $post,
            'encryptedId' => $encryptedId
        ]);
    }

    public function delete($id)
    {
        // Load the encrypter service
        $encrypter = service('encrypter');
        $decryptedId = $encrypter->decrypt(hex2bin($id));
        $id = $decryptedId;
        $postModel = new \App\Models\PostModel();

        // Check if post belongs to logged-in user
        $post = $postModel->find($id);
        if (!$post || $post['user_id'] != session()->get('user_id')) {
            session()->setFlashdata('error', 'Unauthorized access.');
            return redirect()->to('/');
        }

        if ($postModel->delete($id)) {
            session()->setFlashdata('success', 'Post deleted successfully!');
        } else {
            session()->setFlashdata('error', 'Failed to delete post.');
        }

        return redirect()->to('/');
    }



    public function view($id)
    {
        // Load the encrypter service
        $encrypter = service('encrypter');
        $decryptedId = $encrypter->decrypt(hex2bin($id));
        $id = $decryptedId;

        $postModel = new \App\Models\PostModel();
        $commentModel = new \App\Models\CommentModel();
        $likeModel = new \App\Models\LikeModel();

        // Get the post with username
        $post = $postModel
            ->select('posts.*, users.username')
            ->join('users', 'users.id = posts.user_id')
            ->where('posts.id', $id)
            ->first();

        if (!$post) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Post not found');
        }

        // Add encrypted post ID to the post array
        $post['encrypted_id'] = bin2hex($encrypter->encrypt($post['id']));

        // Get comments for this post with usernames
        $comments = $commentModel
            ->select('comments.*, users.username')
            ->join('users', 'users.id = comments.user_id')
            ->where('comments.post_id', $id)
            ->orderBy('comments.created_at', 'ASC')
            ->findAll();

        // Encrypt comment IDs for each comment
        foreach ($comments as &$comment) {
            $comment['encrypted_id'] = bin2hex($encrypter->encrypt($comment['id']));
        }

        // Get like count
        $likeCount = $likeModel
            ->where('post_id', $id)
            ->countAllResults();

        // Check if current user has liked this post
        $userHasLiked = false;
        if (session()->get('isLoggedIn')) {
            $userId = session()->get('user_id');
            $userHasLiked = $likeModel
                ->where('post_id', $id)
                ->where('user_id', $userId)
                ->first() !== null;
        }

        $data = [
            'post' => $post,
            'comments' => $comments,
            'likeCount' => $likeCount,
            'userHasLiked' => $userHasLiked
        ];

        return view('post/view', $data);
    }
}
