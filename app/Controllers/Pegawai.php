<?php

namespace App\Controllers;

use App\Models\ModelPegawai;

class Pegawai extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new ModelPegawai();
    }

    public function index()
    {
        $jumlahBaris = 2;

        // ambil kata kunci dari query string ?katakunci=...
        $katakunci = $this->request->getGet('katakunci');

        // kalau ada keyword, pakai method cari() dari model
        if ($katakunci) {
            $pencarian = $this->model->cari($katakunci);
        } else {
            $pencarian = $this->model;
        }

        $data['katakunci']   = $katakunci ?? '';
        $data['dataPegawai'] = $pencarian->orderBy('id', 'desc')->paginate($jumlahBaris);
        $data['pager']       = $pencarian->pager;

        // nomor urut per halaman (page 1 mulai 0, page 2 mulai 2, dst)
        $page = (int) ($this->request->getVar('page') ?? 1);
        $data['nomor'] = ($page - 1) * $jumlahBaris;

        return view('pegawai_view', $data);
    }

    public function edit($id)
    {
        $row = $this->model->find($id);
        return $this->response->setJSON($row ?? []);
    }

    public function simpan()
    {
        $validasi = \Config\Services::validation();

        $aturan = [
            'nama' => [
                'label'  => 'Nama',
                'rules'  => 'required|min_length[5]',
                'errors' => [
                    'required'   => '{field} harus diisi',
                    'min_length' => 'Minimum karakter untuk field {field} adalah 5 karakter'
                ]
            ],
            'email' => [
                'label'  => 'Email',
                'rules'  => 'required|min_length[5]|valid_email',
                'errors' => [
                    'required'    => '{field} harus diisi',
                    'min_length'  => 'Minimum karakter untuk field {field} adalah 5 karakter',
                    'valid_email' => 'Email yang kamu masukkan tidak valid'
                ]
            ],
            'alamat' => [
                'label'  => 'Alamat',
                'rules'  => 'required|min_length[5]',
                'errors' => [
                    'required'   => '{field} harus diisi',
                    'min_length' => 'Minimum karakter untuk field {field} adalah 5 karakter'
                ]
            ],
        ];

        $validasi->setRules($aturan);

        if ($validasi->withRequest($this->request)->run()) {

            $id = $this->request->getPost('id'); // boleh kosong (insert)

            $data = [
                'nama'   => $this->request->getPost('nama'),
                'email'  => $this->request->getPost('email'),
                'bidang' => $this->request->getPost('bidang'),
                'alamat' => $this->request->getPost('alamat'),
            ];

            // kalau ada id => update, kalau kosong => insert
            if (!empty($id)) {
                $data['id'] = $id;
            }

            $this->model->save($data);

            return $this->response->setJSON([
                'sukses' => 'Berhasil menyimpan data',
                'error'  => false
            ]);
        }

        return $this->response->setJSON([
            'sukses' => false,
            'error'  => $validasi->listErrors()
        ]);
    }

    public function hapus($id)
    {
        $this->model->delete($id);
        return redirect()->to(site_url('pegawai'));
    }
}
