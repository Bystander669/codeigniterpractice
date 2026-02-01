<?php

namespace App\Controllers;

class Comment extends BaseController
{
    public function add($postId)
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'You must be logged in to comment.');
        }

        $encrypter = service('encrypter');
        $decryptedPostId = $encrypter->decrypt(hex2bin($postId));

        $commentModel = new \App\Models\CommentModel();

        $data = [
            'post_id' => $decryptedPostId,
            'user_id' => session()->get('user_id'),
            'content' => $this->request->getPost('content')
        ];

        if ($commentModel->insert($data)) {
            // ✅ FIXED: Redirect with encrypted ID
            return redirect()->to('post/view/' . $postId)->with('success', 'Comment posted successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to post comment.');
        }
    }

    public function edit($commentId)
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'You must be logged in.');
        }

        $encrypter = service('encrypter');
        $decryptedCommentId = $encrypter->decrypt(hex2bin($commentId));

        $commentModel = new \App\Models\CommentModel();
        $comment = $commentModel->find($decryptedCommentId);

        // Check if comment exists
        if (!$comment) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Comment not found');
        }

        // Check if user owns this comment
        if ($comment['user_id'] != session()->get('user_id')) {
            return redirect()->back()->with('error', 'You can only edit your own comments.');
        }

        // Handle POST (update form submission)
        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'content' => 'required|min_length[1]'
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', $this->validator->listErrors());
            }

            $data = [
                'content' => $this->request->getPost('content')
            ];

            if ($commentModel->update($decryptedCommentId, $data)) {
                // ✅ FIXED: Encrypt post_id for redirect
                $encryptedPostId = bin2hex($encrypter->encrypt($comment['post_id']));
                session()->setFlashdata('success', 'Comment updated successfully!');
                return redirect()->to('post/view/' . $encryptedPostId);
            } else {
                session()->setFlashdata('error', 'Failed to update comment.');
                return redirect()->back();
            }
        }
        $encryptedPostId = bin2hex($encrypter->encrypt($comment['post_id']));
        return view('comment/edit', [
            'comment' => $comment,
            'encryptedId' => $commentId,
            'encryptedPostId' => $encryptedPostId

        ]);
    }

    public function delete($commentId)
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'You must be logged in.');
        }

        $encrypter = service('encrypter');
        $decryptedCommentId = $encrypter->decrypt(hex2bin($commentId));

        $commentModel = new \App\Models\CommentModel();
        $comment = $commentModel->find($decryptedCommentId);

        // Check if comment exists
        if (!$comment) {
            return redirect()->back()->with('error', 'Comment not found.');
        }

        // Check if user owns this comment
        if ($comment['user_id'] != session()->get('user_id')) {
            return redirect()->back()->with('error', 'You can only delete your own comments.');
        }

        if ($commentModel->delete($decryptedCommentId)) {
            // ✅ FIXED: Encrypt post_id for redirect
            $encryptedPostId = bin2hex($encrypter->encrypt($comment['post_id']));
            return redirect()->to('post/view/' . $encryptedPostId)->with('success', 'Comment deleted successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to delete comment.');
        }
    }
}
