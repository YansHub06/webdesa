<?php

namespace App\Controllers;

use App\Models\ModelUser;

class Setting extends BaseController
{
    public function __construct()
    {
        $this->ModelUser = new ModelUser(); // Pastikan nama Model sesuai dengan nama file ModelUser
    }

    protected $ModelUser;

    public function index()
    {
        $data = [
            'judul' => 'Pengaturan',
            'page' => 'v_pengaturan',
            'pengaturan' => $this->ModelUser->AllData(),
        ];
        return view('v_back_end', $data);
    }

    public function Input()
    {
        $data = [
            'judul' => 'Input Admin',
            'page' => 'pengaturan/v_input',
        ];
        return view('v_back_end', $data);
    }

    public function simpan()
{
    $validation = \Config\Services::validation();
    $validation->setRules([
        'username' => 'required',
        'nama' => 'required',
        'password' => 'required|min_length[6]', // Pastikan password minimal 6 karakter
         // Pastikan level valid
        'gambar' => 'uploaded[gambar]|is_image[gambar]|max_size[gambar,1024]|ext_in[gambar,jpg,jpeg,png]'
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
    }

    // Ambil data dari form
    $username = $this->request->getPost('username');
    $nama = $this->request->getPost('nama');
    $password = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT); // Enkripsi password
    
    $gambar = $this->request->getFile('gambar');

    // Proses gambar jika valid
    if ($gambar->isValid() && !$gambar->hasMoved()) {
        $newName = $gambar->getRandomName();
        $gambar->move('uploads/pengaturan/', $newName);
    } else {
        return redirect()->back()->with('error', 'Gagal mengunggah gambar.');
    }
    

    // Simpan data ke database
    $data = [
        'username' => $username,
        'nama' => $nama,
        'password' => $password,
        'gambar' => $newName,
        'created_at' => date('Y-m-d H:i:s'), // Set waktu pembuatan
    ];

    // Simpan data ke model
    $this->ModelUser->insert($data);

    return redirect()->to(base_url('Setting'))->with('success', 'Data berhasil disimpan.');
}


public function edit()
{
    // Ambil id_user dari session (user yang sedang login)
    $id_user = session()->get('id_user');

    if (!$id_user) {
        // Jika tidak ada session, redirect ke halaman login
        return redirect()->to(base_url('Auth'))->with('error', 'Silakan login terlebih dahulu.');
    }

    // Ambil data user berdasarkan id_user dari session
    $pengaturan = $this->ModelUser->find($id_user);

    if (!$pengaturan) {
        return redirect()->to(base_url('Setting'))->with('error', 'Data tidak ditemukan.');
    }

    // Kirim data ke view
    $data = [
        'judul' => 'Edit Setting',
        'page' => 'pengaturan/v_edit',
        'pengaturan' => $pengaturan,
    ];

    return view('v_back_end', $data);
}

public function edit_user($id_user)
{
    $pengaturan = $this->ModelUser->find($id_user);
    if (!$pengaturan) {
        return redirect()->to(base_url('Setting'))->with('error', 'Data tidak ditemukan.');
    }

    $data = [
        'judul' => 'Edit User',
        'page' => 'pengaturan/v_edit_user', // view baru
        'pengaturan' => $pengaturan,
    ];

    return view('v_back_end', $data);
}

public function update_user($id_user)
{
    $pengaturan = $this->ModelUser->find($id_user);
    if (!$pengaturan) {
        return redirect()->to(base_url('Setting'))->with('error', 'Data tidak ditemukan.');
    }

    $validation = \Config\Services::validation();
    $validation->setRules([
        'username' => 'required',
        'nama' => 'required',
        'gambar' => 'max_size[gambar,1024]|is_image[gambar]|ext_in[gambar,jpg,jpeg,png]'
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
    }

    $username = $this->request->getPost('username');
    $nama     = $this->request->getPost('nama');
    $gambar   = $this->request->getFile('gambar');

    $dataUpdate = [
        'username' => $username,
        'nama'     => $nama,
    ];

    if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
        $gambarPath = 'uploads/pengaturan/' . $pengaturan['gambar'];
        if (file_exists($gambarPath)) {
            unlink($gambarPath);
        }

        $newName = $gambar->getRandomName();
        $gambar->move('uploads/pengaturan/', $newName);
        $dataUpdate['gambar'] = $newName;
    }

    $this->ModelUser->update($id_user, $dataUpdate);

    return redirect()->to(base_url('Setting'))->with('success', 'Data user berhasil diperbarui.');
}


public function update($id_user)
{
    $pengaturan = $this->ModelUser->find($id_user);

    if (!$pengaturan) {
        return redirect()->to(base_url('Setting'))->with('error_password', 'Data tidak ditemukan.');
    }

    $validation = \Config\Services::validation();
    $validation->setRules([
        'username' => 'required',
        'nama' => 'required',
        'gambar' => 'max_size[gambar,1024]|is_image[gambar]|ext_in[gambar,jpg,jpeg,png]'
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        // Gabungkan semua error validasi jadi string dan simpan ke flashdata error_password
        $errors = implode('<br>', $validation->getErrors());
        return redirect()->back()->with('error_password', $errors)->withInput();
    }

    $username = $this->request->getPost('username');
    $nama = $this->request->getPost('nama');
    $gambar = $this->request->getFile('gambar');

    $password_lama = $this->request->getPost('password_lama');
    $password_baru = $this->request->getPost('password_baru');
    $password_konfirmasi = $this->request->getPost('password_baru_konfirmasi');

    $dataUpdate = [
        'username' => $username,
        'nama' => $nama,
    ];

    // Jika ada input password (minimal salah satu field password diisi)
    if (!empty($password_lama) || !empty($password_baru) || !empty($password_konfirmasi)) {
        // Cek password lama cocok dengan yang di database
        if (!password_verify($password_lama, $pengaturan['password'])) {
            return redirect()->back()->with('error_password', 'Password lama tidak sesuai.')->withInput();
        }

        // Cek panjang password baru minimal 6 karakter
        if (strlen($password_baru) < 6) {
            return redirect()->back()->with('error_password', 'Password baru minimal 6 karakter.')->withInput();
        }

        // Cek konfirmasi password baru
        if ($password_baru !== $password_konfirmasi) {
            return redirect()->back()->with('error_password', 'Konfirmasi password baru tidak cocok.')->withInput();
        }

        // Jika lolos semua validasi password baru, hash dan simpan ke data update
        $dataUpdate['password'] = password_hash($password_baru, PASSWORD_DEFAULT);
    }

    // Jika ada file gambar valid, proses upload & hapus gambar lama
    if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
        $gambarPath = 'uploads/pengaturan/' . $pengaturan['gambar'];
        if (file_exists($gambarPath) && is_file($gambarPath)) {
            unlink($gambarPath);
        }

        $newName = $gambar->getRandomName();
        $gambar->move('uploads/pengaturan/', $newName);
        $dataUpdate['gambar'] = $newName;
    }

    // Lakukan update ke database
    $this->ModelUser->update($id_user, $dataUpdate);

    // Redirect dengan pesan sukses
    return redirect()->to(base_url('Setting'))->with('success', 'Data berhasil diperbarui.');
}


    public function delete($id_user)
    {
        // Ambil data struktur berdasarkan ID
        $pengaturan = $this->ModelUser->find($id_user);

        if (!$pengaturan) {
            return redirect()->to(base_url('Setting'))->with('error', 'Data tidak ditemukan.');
        }

        // Hapus gambar dari folder jika ada
        $gambarPath = 'uploads/pengaturan/' . $pengaturan['gambar'];
        if (file_exists($gambarPath) && is_file($gambarPath)) {
            unlink($gambarPath);
        }

        // Hapus data dari database
        $this->ModelUser->delete($id_user);

        return redirect()->to(base_url('Setting'))->with('success', 'Data berhasil dihapus.');
    }
}
