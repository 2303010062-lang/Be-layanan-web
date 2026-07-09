<?php

require_once __DIR__ . "/../model/Dosen.php";
require_once __DIR__ . "/../helper/Response.php";

class DosenController
{
    private $dosen;

    public function __construct()
    {
        $this->dosen = new Dosen();
    }

    // ==========================
    // GET ALL
    // ==========================
    public function index()
    {
        $data = $this->dosen->getAll();

        Response::success(
            "Data dosen berhasil diambil.",
            $data
        );
    }

    // ==========================
    // GET BY ID
    // ==========================
    public function show()
    {
        $id = $_GET['id'] ?? 0;

        $data = $this->dosen->getById($id);

        if (!$data) {
            Response::error("Data dosen tidak ditemukan.");
        }

        Response::success(
            "Data dosen ditemukan.",
            $data
        );
    }

    // ==========================
    // INSERT
    // ==========================
    public function store()
    {
        $user_id = trim($_POST['user_id'] ?? '');
        $nidn    = trim($_POST['nidn'] ?? '');
        $nama    = trim($_POST['nama'] ?? '');
        $prodi   = trim($_POST['prodi'] ?? '');
        $no_hp   = trim($_POST['no_hp'] ?? '');

        if (
            empty($user_id) ||
            empty($nidn) ||
            empty($nama) ||
            empty($prodi) ||
            empty($no_hp)
        ) {
            Response::error("Semua field wajib diisi.");
        }

        $hasil = $this->dosen->insert(
            $user_id,
            $nidn,
            $nama,
            $prodi,
            $no_hp
        );

        if (!$hasil) {
            Response::error("Gagal menambahkan dosen.");
        }

        Response::success("Dosen berhasil ditambahkan.");
    }

    // ==========================
    // UPDATE
    // ==========================
    public function update()
    {
        $id     = trim($_POST['id'] ?? '');
        $nidn   = trim($_POST['nidn'] ?? '');
        $nama   = trim($_POST['nama'] ?? '');
        $prodi  = trim($_POST['prodi'] ?? '');
        $no_hp  = trim($_POST['no_hp'] ?? '');

        if (
            empty($id) ||
            empty($nidn) ||
            empty($nama) ||
            empty($prodi) ||
            empty($no_hp)
        ) {
            Response::error("Semua field wajib diisi.");
        }

        $hasil = $this->dosen->update(
            $id,
            $nidn,
            $nama,
            $prodi,
            $no_hp
        );

        if (!$hasil) {
            Response::error("Update dosen gagal.");
        }

        Response::success("Data dosen berhasil diupdate.");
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

        $hasil = $this->dosen->delete($id);

        if (!$hasil) {
            Response::error("Gagal menghapus dosen.");
        }

        Response::success("Data dosen berhasil dihapus.");
    }
}