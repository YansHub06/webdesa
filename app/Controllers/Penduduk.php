<?php

namespace App\Controllers;

use App\Models\ModelPenduduk;

class Penduduk extends BaseController
{
    protected $ModelPenduduk;

    public function __construct()
    {
        $this->ModelPenduduk = new ModelPenduduk();
    }

    public function index()
    {
        $data = [
            'judul' => 'Data Penduduk',
            'page' => 'dusun/v_index',
            'penduduk' => $this->ModelPenduduk->findAll(),
        ];
        return view('v_back_end', $data);
    }

    public function Input()
    {
        $data = [
            'judul' => 'Input Data Penduduk',
            'page' => 'dusun/v_input',
        ];
        return view('v_back_end', $data);
    }

    public function simpan()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_dusun' => 'required',
            'kepala_dusun' => 'required',
            'laki_laki' => 'required|integer',
            'perempuan' => 'required|integer'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        $data = [
            'nama_dusun' => $this->request->getPost('nama_dusun'),
            'kepala_dusun' => $this->request->getPost('kepala_dusun'),
            'laki_laki' => $this->request->getPost('laki_laki'),
            'perempuan' => $this->request->getPost('perempuan'),
        ];

        $this->ModelPenduduk->insert($data);

        return redirect()->to(base_url('Penduduk'))->with('success', 'Data berhasil disimpan.');
    }

    public function edit($id)
    {
        $penduduk = $this->ModelPenduduk->find($id);

        if (!$penduduk) {
            return redirect()->to(base_url('Penduduk'))->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'judul' => 'Edit Data Penduduk',
            'page' => 'dusun/v_edit',
            'penduduk' => $penduduk,
        ];
        return view('v_back_end', $data);
    }

    public function update($id)
    {
        $penduduk = $this->ModelPenduduk->find($id);

        if (!$penduduk) {
            return redirect()->to(base_url('Penduduk'))->with('error', 'Data tidak ditemukan.');
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_dusun' => 'required',
            'kepala_dusun' => 'required',
            'laki_laki' => 'required|integer',
            'perempuan' => 'required|integer'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        $dataUpdate = [
            'nama_dusun' => $this->request->getPost('nama_dusun'),
            'kepala_dusun' => $this->request->getPost('kepala_dusun'),
            'laki_laki' => $this->request->getPost('laki_laki'),
            'perempuan' => $this->request->getPost('perempuan'),
        ];

        $this->ModelPenduduk->update($id, $dataUpdate);

        return redirect()->to(base_url('Penduduk'))->with('success', 'Data berhasil diperbarui.');
    }

    public function delete($id)
    {
        $penduduk = $this->ModelPenduduk->find($id);

        if (!$penduduk) {
            return redirect()->to(base_url('Penduduk'))->with('error', 'Data tidak ditemukan.');
        }

        $this->ModelPenduduk->delete($id);

        return redirect()->to(base_url('Penduduk'))->with('success', 'Data berhasil dihapus.');
    }
}
