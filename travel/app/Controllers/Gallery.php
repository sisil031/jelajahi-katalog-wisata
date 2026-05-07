<?php

namespace App\Controllers;

use App\Models\GalleryModel;
use CodeIgniter\Controller;

/**
 * ---------------------------------------------------------------
 * Gallery Controller
 * File    : app/Controllers/Gallery.php
 * Deskripsi: Controller utama untuk fitur CRUD Katalog Wisata JELAJAHI.
 *            Menangani operasi: Read, Create, Update, Delete beserta
 *            manajemen file upload gambar destinasi (simpan & hapus file fisik).
 * ---------------------------------------------------------------
 */
class Gallery extends BaseController
{
    /** @var GalleryModel Instance model galeri */
    protected GalleryModel $galleryModel;

    /** @var string Path folder upload relatif dari public/ */
    protected string $uploadPath = FCPATH . 'uploads/';

    /** @var array Tipe MIME yang diizinkan untuk upload gambar */
    protected array $allowedMime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    /** @var int Ukuran maksimum file upload dalam KB (2 MB) */
    protected int $maxSize = 2048;

    // -------------------------------------------------------
    // Constructor
    // -------------------------------------------------------

    public function __construct()
    {
        // Pastikan folder upload ada, jika tidak buat otomatis
        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }

    // -------------------------------------------------------
    // READ - Menampilkan seluruh data galeri (Halaman Utama)
    // -------------------------------------------------------

    /**
     * index()
     * Route: GET /gallery atau GET /
     * Menampilkan daftar semua foto dalam bentuk card grid Bootstrap.
     */
    public function index(): string
    {
        $model = new GalleryModel();

        $data = [
            'title'     => 'Katalog Destinasi Wisata',
            'galleries' => $model->getAllGalleries(),
        ];

        return view('gallery/index', $data);
    }

    // -------------------------------------------------------
    // SHOW - Menampilkan detail satu destinasi
    // -------------------------------------------------------

    /**
     * show($id)
     * Route: GET /gallery/show/{id}
     * Menampilkan halaman detail destinasi wisata.
     */
    public function show(int $id): string
    {
        $model   = new GalleryModel();
        $gallery = $model->getGalleryById($id);

        if (!$gallery) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                "Destinasi dengan ID #{$id} tidak ditemukan."
            );
        }

        $data = [
            'title'   => esc($gallery['judul']) . ' — Detail Destinasi',
            'gallery' => $gallery,
            'related' => $model->where('kategori', $gallery['kategori'])
                               ->where('id !=', $id)
                               ->orderBy('created_at', 'DESC')
                               ->findAll(3),
        ];

        return view('gallery/show', $data);
    }

    // -------------------------------------------------------
    // CREATE - Tampilkan Form & Proses Simpan Data Baru
    // -------------------------------------------------------

    /**
     * create()
     * Route: GET /gallery/create
     * Menampilkan form input untuk menambahkan foto baru.
     */
    public function create(): string
    {
        $data = [
            'title'      => 'Tambah Destinasi Baru',
            'validation' => \Config\Services::validation(),
        ];

        return view('gallery/create', $data);
    }

    /**
     * store()
     * Route: POST /gallery/store
     * Memproses data dari form create:
     *   1. Validasi input teks
     *   2. Validasi & upload file gambar
     *   3. Simpan data ke database
     */
    public function store()
    {
        $model = new GalleryModel();

        // --- 1. Validasi input teks ---
        $rules = [
            'judul'      => 'required|min_length[3]|max_length[255]',
            'fotografer' => 'required|min_length[3]|max_length[100]',
            'kategori'   => 'required|max_length[100]',
            'deskripsi'  => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return view('gallery/create', [
                'title'      => 'Tambah Destinasi Baru',
                'validation' => $this->validator,
            ]);
        }

        // --- 2. Proses Upload Gambar ---
        $namaFile = null;
        $file     = $this->request->getFile('gambar');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Validasi ukuran dan tipe file
            if ($file->getSize() > ($this->maxSize * 1024)) {
                return view('gallery/create', [
                    'title'      => 'Tambah Destinasi Baru',
                    'validation' => $this->validator,
                    'error_img'  => 'Ukuran file melebihi batas maksimum 2 MB.',
                ]);
            }

            if (!in_array($file->getMimeType(), $this->allowedMime)) {
                return view('gallery/create', [
                    'title'      => 'Tambah Destinasi Baru',
                    'validation' => $this->validator,
                    'error_img'  => 'Format file tidak valid. Hanya diizinkan: JPG, PNG, GIF, WEBP.',
                ]);
            }

            // Generate nama file unik untuk menghindari konflik
            $namaFile = $file->getRandomName();
            $file->move($this->uploadPath, $namaFile);
        }

        // --- 3. Simpan data ke database ---
        $model->saveGallery([
            'judul'      => $this->request->getPost('judul'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'kategori'   => $this->request->getPost('kategori'),
            'fotografer' => $this->request->getPost('fotografer'),
            'gambar'     => $namaFile,
        ]);

        return redirect()->to('/gallery')->with('success', 'Destinasi wisata berhasil ditambahkan!');
    }

    // -------------------------------------------------------
    // UPDATE - Tampilkan Form Edit & Proses Update Data
    // -------------------------------------------------------

    /**
     * edit($id)
     * Route: GET /gallery/edit/{id}
     * Menampilkan form edit dengan data yang sudah ada.
     */
    public function edit(int $id): string
    {
        $model   = new GalleryModel();
        $gallery = $model->getGalleryById($id);

        // Jika data tidak ditemukan, lempar 404
        if (!$gallery) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                "Data galeri dengan ID #{$id} tidak ditemukan."
            );
        }

        $data = [
            'title'      => 'Edit Destinasi: ' . esc($gallery['judul']),
            'gallery'    => $gallery,
            'validation' => \Config\Services::validation(),
        ];

        return view('gallery/edit', $data);
    }

    /**
     * update($id)
     * Route: POST /gallery/update/{id}
     * Memproses update data:
     *   1. Validasi input teks
     *   2. Jika ada gambar baru diupload:
     *      - Hapus file gambar LAMA dari folder lokal (unlink)
     *      - Upload dan simpan gambar BARU
     *   3. Update record di database
     */
    public function update(int $id)
    {
        $model   = new GalleryModel();
        $gallery = $model->getGalleryById($id);

        if (!$gallery) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                "Data galeri dengan ID #{$id} tidak ditemukan."
            );
        }

        // --- 1. Validasi input teks ---
        $rules = [
            'judul'      => 'required|min_length[3]|max_length[255]',
            'fotografer' => 'required|min_length[3]|max_length[100]',
            'kategori'   => 'required|max_length[100]',
            'deskripsi'  => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return view('gallery/edit', [
                'title'      => 'Edit Destinasi: ' . esc($gallery['judul']),
                'gallery'    => $gallery,
                'validation' => $this->validator,
            ]);
        }

        // --- 2. Proses Upload Gambar Baru (jika ada) ---
        $namaFileBaru = $gallery['gambar']; // Default: tetap pakai gambar lama
        $file         = $this->request->getFile('gambar');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Validasi ukuran file baru
            if ($file->getSize() > ($this->maxSize * 1024)) {
                return view('gallery/edit', [
                    'title'      => 'Edit Destinasi: ' . esc($gallery['judul']),
                    'gallery'    => $gallery,
                    'validation' => $this->validator,
                    'error_img'  => 'Ukuran file melebihi batas maksimum 2 MB.',
                ]);
            }

            // Validasi tipe MIME file baru
            if (!in_array($file->getMimeType(), $this->allowedMime)) {
                return view('gallery/edit', [
                    'title'      => 'Edit Destinasi: ' . esc($gallery['judul']),
                    'gallery'    => $gallery,
                    'validation' => $this->validator,
                    'error_img'  => 'Format file tidak valid. Hanya diizinkan: JPG, PNG, GIF, WEBP.',
                ]);
            }

            // HAPUS FILE GAMBAR LAMA dari folder lokal jika ada
            if (!empty($gallery['gambar'])) {
                $pathGambarLama = $this->uploadPath . $gallery['gambar'];
                if (file_exists($pathGambarLama)) {
                    unlink($pathGambarLama); // Hapus file fisik
                }
            }

            // Upload gambar baru dengan nama unik
            $namaFileBaru = $file->getRandomName();
            $file->move($this->uploadPath, $namaFileBaru);
        }

        // --- 3. Update record di database ---
        $model->updateGallery($id, [
            'judul'      => $this->request->getPost('judul'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'kategori'   => $this->request->getPost('kategori'),
            'fotografer' => $this->request->getPost('fotografer'),
            'gambar'     => $namaFileBaru,
        ]);

        return redirect()->to('/gallery')->with('success', 'Data destinasi berhasil diperbarui!');
    }

    // -------------------------------------------------------
    // DELETE - Hapus Data & File Fisik Gambar
    // -------------------------------------------------------

    /**
     * delete($id)
     * Route: GET /gallery/delete/{id}
     * Menghapus record dari database DAN menghapus file fisik
     * gambar dari folder public/uploads/ menggunakan unlink().
     */
    public function delete(int $id)
    {
        $model   = new GalleryModel();
        $gallery = $model->getGalleryById($id);

        if (!$gallery) {
            return redirect()->to('/gallery')->with('error', 'Destinasi tidak ditemukan.');
        }

        // HAPUS FILE FISIK GAMBAR dari folder lokal
        if (!empty($gallery['gambar'])) {
            $pathGambar = $this->uploadPath . $gallery['gambar'];
            if (file_exists($pathGambar)) {
                unlink($pathGambar); // Hapus file dari storage
            }
        }

        // HAPUS RECORD dari database
        $model->deleteGallery($id);

        return redirect()->to('/gallery')->with('success', 'Destinasi berhasil dihapus dari katalog.');
    }
}
