<?php

namespace App\Controllers;

use App\Models\LikeModel;

class LikeController extends BaseController
{
    public function toggle($postId)
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('login')->with('error', 'You must be logged in to like posts.');
        }

        $userId = session()->get('user_id');
        $likeModel = new LikeModel();

        // Check if user already liked this post
        $existingLike = $likeModel
            ->where('post_id', $postId)
            ->where('user_id', $userId)
            ->first();

        if ($existingLike) {
            // Unlike: Delete the like
            $likeModel->delete($existingLike['id']);
            $message = 'Post unliked successfully!';
        } else {
            // Like: Add new like
            $likeModel->insert([
                'post_id' => $postId,
                'user_id' => $userId
            ]);
            $message = 'Post liked successfully!';
        }

        return redirect()->back()->with('success', $message);
    }

    public function getLikeCount($postId)
    {
        $likeModel = new LikeModel();

        $count = $likeModel
            ->where('post_id', $postId)
            ->countAllResults();

        return $this->response->setJSON(['count' => $count]);
    }
}
