<?php
namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AuthController extends Controller
{
    public function login()
    {
        if (session()->get('logged_in')) return redirect()->to('/dashboard');
        return view('auth/login');
    }

    public function loginProcess()
    {
        $model = new UserModel();
        $user  = $model->where('email', $this->request->getPost('email'))
                       ->where('is_active', 1)->first();

        if ($user && password_verify($this->request->getPost('password'), $user['password'])) {
            session()->set([
                'logged_in' => true,
                'user_id'   => $user['id'],
                'user_name' => $user['name'],
                'user_role' => $user['role'],
            ]);
            return redirect()->to('/dashboard');
        }

        session()->setFlashdata('error', 'Email atau password salah.');
        return redirect()->to('/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}