<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class UserOnlyFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Must be logged in
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Must NOT be admin
        if ($session->get('role') === 'admin') {
            return redirect()->to('/admin/users')
                ->with('error', 'Admins cannot access this page.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}
