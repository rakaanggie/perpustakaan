<?php

namespace App\Controllers;

use App\Models\BukuModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Buku extends BaseController
{
    protected $bukuModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
    }

    /**
     * Menampilkan seluruh data buku
     */
    public function index()
    {
        $data['buku'] = $this->bukuModel
            ->orderBy('judul', 'ASC')
            ->findAll();

        return view('buku/index', $data);
    }

    /**
     * Menampilkan halaman tambah buku
     */
    public function create()
    {
        return view('buku/create');
    }

    /**
     * Menyimpan data buku baru
     */
    public function store()
    {
        $rules = [
            'isbn' => [
                'rules' => 'required|is_unique[buku.isbn]',
                'errors' => [
                    'required'  => 'ISBN wajib diisi.',
                    'is_unique' => 'ISBN sudah digunakan.'
                ]
            ],

            'judul' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Judul wajib diisi.'
                ]
            ],

            'penulis' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Penulis wajib diisi.'
                ]
            ],

            'tahun' => [
                'rules' => 'required|numeric|greater_than_equal_to[1900]|less_than_equal_to[' . date('Y') . ']',
                'errors' => [
                    'required' => 'Tahun wajib diisi.',
                    'numeric' => 'Tahun harus berupa angka.',
                    'greater_than_equal_to' => 'Tahun minimal 1900.',
                    'less_than_equal_to' => 'Tahun tidak valid.'
                ]
            ],

            'stok' => [
                'rules' => 'required|integer|greater_than_equal_to[0]',
                'errors' => [
                    'required' => 'Stok wajib diisi.',
                    'integer' => 'Stok harus berupa angka.',
                    'greater_than_equal_to' => 'Stok tidak boleh negatif.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {

            return redirect()
                ->back()
                ->withInput()
                ->with('validation', $this->validator);
        }

        $this->bukuModel->save([
            'isbn'     => $this->request->getPost('isbn'),
            'judul'    => $this->request->getPost('judul'),
            'penulis'  => $this->request->getPost('penulis'),
            'tahun'    => $this->request->getPost('tahun'),
            'stok'     => $this->request->getPost('stok')
        ]);

        return redirect()
            ->to(base_url('/'))
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    /**
     * Menampilkan halaman edit
     */
    public function edit($isbn)
    {
        $data['buku'] = $this->bukuModel->find($isbn);

        if (!$data['buku']) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('buku/edit', $data);
    }

    /**
     * Mengupdate data buku
     */
    public function update($isbn)
    {
        $rules = [

            'judul' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Judul wajib diisi.'
                ]
            ],

            'penulis' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Penulis wajib diisi.'
                ]
            ],

            'tahun' => [
                'rules' => 'required|numeric|greater_than_equal_to[1900]|less_than_equal_to[' . date('Y') . ']',
                'errors' => [
                    'required' => 'Tahun wajib diisi.',
                    'numeric' => 'Tahun harus berupa angka.',
                    'greater_than_equal_to' => 'Tahun minimal 1900.',
                    'less_than_equal_to' => 'Tahun tidak valid.'
                ]
            ],

            'stok' => [
                'rules' => 'required|integer|greater_than_equal_to[0]',
                'errors' => [
                    'required' => 'Stok wajib diisi.',
                    'integer' => 'Stok harus berupa angka.',
                    'greater_than_equal_to' => 'Stok tidak boleh negatif.'
                ]
            ]

        ];

        if (!$this->validate($rules)) {

            return redirect()
                ->to(base_url('buku/edit/' . $isbn))
                ->withInput()
                ->with('validation', $this->validator);

        }

        $this->bukuModel->update($isbn, [

            'judul'   => $this->request->getPost('judul'),
            'penulis' => $this->request->getPost('penulis'),
            'tahun'   => $this->request->getPost('tahun'),
            'stok'    => $this->request->getPost('stok')

        ]);

        return redirect()
            ->to(base_url('/'))
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    /**
     * Menghapus data buku
     */
    public function delete($isbn)
    {
        $buku = $this->bukuModel->find($isbn);

        if (!$buku) {
            throw PageNotFoundException::forPageNotFound();
        }

        $this->bukuModel->delete($isbn);

        return redirect()
            ->to(base_url('/'))
            ->with('success', 'Data buku berhasil dihapus.');
    }
}