<?php

require_once __DIR__ . "/../model/MataKuliah.php";
require_once __DIR__ . "/../helper/Response.php";

class MataKuliahController
{
    private $matakuliah;

    public function __construct()
    {
        $this->matakuliah = new MataKuliah();
    }

    // ==========================
    // GET ALL
    // ==========================
    public function index()
    {
        $data = $this->matakuliah->getAll();

        Response::success(
            "Data mata kuliah berhasil diambil.",
            $data
        );
    }

    // ==========================
    // GET BY ID
    // ==========================
    public function show()
    {
        $id = $_GET['id'] ?? 0;

        $data = $this->matakuliah->getById($id);

        if (!$data) {
            Response::error("Data mata kuliah tidak ditemukan.");
        }

        Response::success(
            "Data mata kuliah ditemukan.",
            $data
        );
    }

    // ==========================
    // INSERT
    // ==========================
    public function store()
    {
        $kode_mk = trim($_POST['kode_mk'] ?? '');
        $nama_mk = trim($_POST['nama_mk'] ?? '');
        $sks = trim($_POST['sks'] ?? '');
        $semester = trim($_POST['semester'] ?? '');

        if (
            empty($kode_mk) ||
            empty($nama_mk) ||
            empty($sks) ||
            empty($semester)
        ) {
            Response::error("Semua field wajib diisi.");
        }

        $hasil = $this->matakuliah->insert(
            $kode_mk,
            $nama_mk,
            $sks,
            $semester
        );

        if (!$hasil) {
            Response::error("Gagal menambahkan mata kuliah.");
        }

        Response::success("Mata kuliah berhasil ditambahkan.");
    }

    // ==========================
    // UPDATE
    // ==========================
    public function update()
    {
        $id = trim($_POST['id'] ?? '');
        $kode_mk = trim($_POST['kode_mk'] ?? '');
        $nama_mk = trim($_POST['nama_mk'] ?? '');
        $sks = trim($_POST['sks'] ?? '');
        $semester = trim($_POST['semester'] ?? '');

        if (
            empty($id) ||
            empty($kode_mk) ||
            empty($nama_mk) ||
            empty($sks) ||
            empty($semester)
        ) {
            Response::error("Semua field wajib diisi.");
        }

        $hasil = $this->matakuliah->update(
            $id,
            $kode_mk,
            $nama_mk,
            $sks,
            $semester
        );

        if (!$hasil) {
            Response::error("Update mata kuliah gagal.");
        }

        Response::success("Data mata kuliah berhasil diupdate.");
    }

    // ==========================
    // DELETE
    // ==========================
    public function delete()
    {
        $id = $_GET['id'] ?? 0;

        if (empty($id)) {
            Response::error("ID tidak ditemukan.");
        }

        $hasil = $this->matakuliah->delete($id);

        if (!$hasil) {
            Response::error("Gagal menghapus mata kuliah.");
        }

        Response::success("Data mata kuliah berhasil dihapus.");
    }
}