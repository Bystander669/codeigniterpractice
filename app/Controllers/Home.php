<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        helper('text');

        $data = [];

        $postModel = new \App\Models\PostModel();
        $likeModel = new \App\Models\LikeModel();

        // Load the encrypter service
        $encrypter = service('encrypter');

        // Get all posts with username
        $data['posts'] = $postModel
            ->select('posts.*, users.username')
            ->join('users', 'users.id = posts.user_id')
            ->orderBy('posts.created_at', 'DESC')
            ->findAll();

        // Add like count and encrypt ID for each post
        foreach ($data['posts'] as &$post) {
            $post['like_count'] = $likeModel
                ->where('post_id', $post['id'])
                ->countAllResults();

            // Encrypt the post ID
            $post['encrypted_id'] = bin2hex($encrypter->encrypt($post['id']));
        }

        return view('home', $data);
    }
}
