<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * ---------------------------------------------------------------
 * GalleryModel
 * File  : app/Models/GalleryModel.php
 * Table : galleries
 * ---------------------------------------------------------------
 * Model ini mengelola semua operasi database untuk tabel galleries
 * (Katalog Wisata JELAJAHI). Menggunakan fitur bawaan CI4 Model.
 * ---------------------------------------------------------------
 */
class GalleryModel extends Model
{
    // -------------------------------------------------------
    // Konfigurasi Model
    // -------------------------------------------------------

    /** Nama tabel yang terhubung dengan model ini */
    protected $table = 'galleries';

    /** Primary key tabel */
    protected $primaryKey = 'id';

    /** Tipe kembalian data: 'array' atau 'object' */
    protected $returnType = 'array';

    /** Kolom yang boleh diisi (mass assignment protection) */
    protected $allowedFields = [
        'judul',
        'deskripsi',
        'kategori',
        'fotografer',
        'gambar',
    ];

    // -------------------------------------------------------
    // Timestamps - CI4 akan otomatis mengisi created_at & updated_at
    // -------------------------------------------------------
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // -------------------------------------------------------
    // Validasi Data (dipakai oleh Controller)
    // -------------------------------------------------------
    protected $validationRules = [
        'judul'      => 'required|min_length[3]|max_length[255]',
        'fotografer' => 'required|min_length[3]|max_length[100]',
        'kategori'   => 'required|max_length[100]',
        'deskripsi'  => 'permit_empty',
    ];

    protected $validationMessages = [
        'judul' => [
            'required'   => 'Nama destinasi wajib diisi.',
            'min_length' => 'Nama destinasi minimal 3 karakter.',
            'max_length' => 'Nama destinasi maksimal 255 karakter.',
        ],
        'fotografer' => [
            'required'   => 'Lokasi/Provinsi wajib diisi.',
            'min_length' => 'Lokasi/Provinsi minimal 3 karakter.',
        ],
        'kategori' => [
            'required' => 'Kategori wisata wajib dipilih.',
        ],
    ];

    protected $skipValidation = false;

    // -------------------------------------------------------
    // Method Kustom
    // -------------------------------------------------------

    /**
     * Ambil semua data gallery, diurutkan dari terbaru.
     *
     * @return array
     */
    public function getAllGalleries(): array
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Ambil satu data gallery berdasarkan ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getGalleryById(int $id): ?array
    {
        return $this->find($id);
    }

    /**
     * Simpan data gallery baru ke database.
     *
     * @param array $data
     * @return bool
     */
    public function saveGallery(array $data): bool
    {
        return $this->insert($data, false);
    }

    /**
     * Update data gallery berdasarkan ID.
     *
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function updateGallery(int $id, array $data): bool
    {
        return $this->update($id, $data);
    }

    /**
     * Hapus data gallery berdasarkan ID.
     *
     * @param int $id
     * @return bool
     */
    public function deleteGallery(int $id): bool
    {
        return $this->delete($id);
    }
}
