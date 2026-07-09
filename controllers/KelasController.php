<?php

require_once __DIR__ . "/../model/Kelas.php";
require_once __DIR__ . "/../helper/Response.php";

class KelasController
{
    private $kelas;

    public function __construct()
    {
        $this->kelas = new Kelas();
    }

    // ==========================
    // GET ALL
    // ==========================
    public function index()
    {
        $data = $this->kelas->getAll();

        Response::success(
            "Data kelas berhasil diambil.",
            $data
        );
    }

    // ==========================
    // GET BY ID
    // ==========================
    public function show()
    {
        $id = $_GET['id'] ?? 0;

        $data = $this->kelas->getById($id);

        if (!$data) {
            Response::error("Data kelas tidak ditemukan.");
        }

        Response::success(
            "Data kelas ditemukan.",
            $data
        );
    }

    // ==========================
    // INSERT
    // ==========================
    public function store()
{
    $nama_kelas = trim($_POST['nama_kelas'] ?? '');
    $prodi = trim($_POST['prodi'] ?? '');
    $angkatan = trim($_POST['angkatan'] ?? '');

    if (
        empty($nama_kelas) ||
        empty($prodi) ||
        empty($angkatan)
    ) {
        Response::error("Semua field wajib diisi.");
    }

    $hasil = $this->kelas->insert(
        $nama_kelas,
        $prodi,
        $angkatan
    );

    if (!$hasil) {
        Response::error("Gagal menambahkan kelas.");
    }

    Response::success("Kelas berhasil ditambahkan.");
}

    // ==========================
    // UPDATE
    // ==========================
    public function update()
{
    $id = trim($_POST['id'] ?? '');
    $nama_kelas = trim($_POST['nama_kelas'] ?? '');
    $prodi = trim($_POST['prodi'] ?? '');
    $angkatan = trim($_POST['angkatan'] ?? '');

    if (
        empty($id) ||
        empty($nama_kelas) ||
        empty($prodi) ||
        empty($angkatan)
    ) {
        Response::error("Semua field wajib diisi.");
    }

    $hasil = $this->kelas->update(
        $id,
        $nama_kelas,
        $prodi,
        $angkatan
    );

    if (!$hasil) {
        Response::error("Update kelas gagal.");
    }

    Response::success("Data kelas berhasil diupdate.");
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

        $hasil = $this->kelas->delete($id);

        if (!$hasil) {
            Response::error("Gagal menghapus kelas.");
        }

        Response::success("Data kelas berhasil dihapus.");
    }
}