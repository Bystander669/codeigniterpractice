<?php

namespace App\Controllers;

use App\Models\UserModel;

class Admin extends BaseController
{
    public function users()
    {
        $userModel = new UserModel();
        $encrypter = service('encrypter');
        $data['users'] = $userModel->findAll();

        foreach ($data['users'] as &$user) {
            $user['encrypted_id'] = bin2hex($encrypter->encrypt($user['id']));
        }

        return view('admin/users', $data);
    }

    public function delete($id)
    {
        $userModel = new UserModel();

        if ($userModel->delete($id)) {
            session()->setFlashdata('success', 'User deleted successfully!');
        } else {
            session()->setFlashdata('error', 'Failed to delete user.');
        }

        return redirect()->to('/admin/users');
    }
}
