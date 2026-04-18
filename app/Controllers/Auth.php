<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ModelAuth;
use CodeIgniter\I18n\Time;

class Auth extends BaseController
{
    protected $ModelAuth;
    protected $db;

    public function __construct()
    {
        $this->ModelAuth = new ModelAuth();
        $this->db = \Config\Database::connect(); // ✅ Inisialisasi DB
    }

    public function index()
    {
        $data = ['judul' => 'Login'];
        return view('v_login', $data);
    }

    public function login()
    {
        if ($this->validate([
            'username' => [
                'label' => 'Username',
                'rules' => 'required',
                'errors' => ['required' => '{field} Tidak Boleh Kosong!']
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required',
                'errors' => ['required' => '{field} Tidak Boleh Kosong!']
            ],
        ])) {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            $user = $this->ModelAuth->getUserByUsername($username);

            if ($user) {
                if (password_verify($password, $user['password'])) {
                    session()->set([
                        'id_user'   => $user['id_user'],
                        'username'  => $user['username'],
                        'nama'      => $user['nama'],
                        'gambar'    => $user['gambar'],
                        'isLoggedIn'=> true
                    ]);
                    return redirect()->to('Admin');
                } else {
                    session()->setFlashdata('pesan', 'Password salah.');
                    return redirect()->to('Auth/index')->withInput();
                }
            } else {
                session()->setFlashdata('pesan', 'Username tidak ditemukan.');
                return redirect()->to('Auth/index')->withInput();
            }
        } else {
            return redirect()->to('Auth/index')->withInput();
        }
    }

    public function register()
    {
        if ($this->validate([
            'username' => [
                'label' => 'Username',
                'rules' => 'required|is_unique[tbl_user.username]',
                'errors' => [
                    'required' => '{field} Tidak Boleh Kosong!',
                    'is_unique' => '{field} sudah terdaftar!'
                ]
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required|min_length[6]',
                'errors' => [
                    'required' => '{field} Tidak Boleh Kosong!',
                    'min_length' => '{field} minimal 6 karakter!'
                ]
            ],
            'confirm_password' => [
                'label' => 'Konfirmasi Password',
                'rules' => 'required|matches[password]',
                'errors' => [
                    'required' => '{field} Tidak Boleh Kosong!',
                    'matches' => 'Password tidak cocok!'
                ]
            ],
            'nama' => [
                'label' => 'Nama',
                'rules' => 'required',
                'errors' => ['required' => '{field} Tidak Boleh Kosong!']
            ]
        ])) {
            $data = [
                'username' => $this->request->getPost('username'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'nama'     => $this->request->getPost('nama'),
                'foto'     => ''
            ];

            $this->ModelAuth->save($data);

            session()->setFlashdata('pesan', 'Registrasi berhasil! Silakan login.');
            return redirect()->to('Auth/index');
        } else {
            return redirect()->to('Auth/register')->withInput();
        }
    }

    public function registerView()
    {
        return view('auth/register');
    }

    public function forgotPassword()
    {
        return view('auth/forgot_password');
    }

    public function sendResetToken()
    {
        $email = $this->request->getPost('email');
        $user = $this->db->table('tbl_user')->where('email', $email)->get()->getRow();

        if (!$user) {
            return redirect()->back()->with('pesan', 'Email tidak ditemukan.');
        }

        $token = bin2hex(random_bytes(50));
        $this->db->table('password_resets')->insert([
            'email'      => $email,
            'token'      => $token,
            'created_at' => Time::now()
        ]);

        $resetLink = base_url("auth/resetPassword/$token");

        $emailService = \Config\Services::email();
        $emailService->setTo($email);
        $emailService->setSubject('Reset Password');
        $emailService->setMessage("Klik link berikut untuk reset password Anda: <a href='$resetLink'>$resetLink</a>");

        if ($emailService->send()) {
            return redirect()->back()->with('pesan', 'Link reset telah dikirim ke email Anda.');
        } else {
            return redirect()->back()->with('pesan', 'Gagal mengirim email.');
        }
    }

    public function resetPassword($token)
    {
        $data['token'] = $token;
        return view('auth/reset_password', $data);
    }

    public function saveNewPassword()
    {
        $token = $this->request->getPost('token');
        $password = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);

        $reset = $this->db->table('password_resets')->where('token', $token)->get()->getRow();

        if (!$reset) {
            return redirect()->to('auth/login')->with('pesan', 'Token tidak valid atau kadaluarsa.');
        }

        $this->db->table('tbl_user')->where('email', $reset->email)->update([
            'password' => $password
        ]);

        $this->db->table('password_resets')->where('email', $reset->email)->delete();

        return redirect()->to('auth/login')->with('pesan', 'Password berhasil diubah. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('Auth/index');
    }
}
