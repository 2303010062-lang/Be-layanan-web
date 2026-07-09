<?php

require_once __DIR__ . "/../model/Akademik.php";
require_once __DIR__ . "/../helper/Response.php";

class AkademikController
{
    private $akademik;

    public function __construct()
    {
        $this->akademik = new Akademik();
    }

    // GET ALL
    public function index()
    {
        $data = $this->akademik->getAll();

        Response::success(
            "Data akademik berhasil diambil.",
            $data
        );
    }

    // GET BY ID
    public function show()
    {
        $id = $_GET['id'] ?? 0;

        $data = $this->akademik->getById($id);

        if (!$data) {
            Response::error("Data akademik tidak ditemukan.");
        }

        Response::success(
            "Data akademik ditemukan.",
            $data
        );
    }

    // INSERT
    public function store()
    {
        $tahun_ajaran = trim($_POST['tahun_ajaran'] ?? '');
        $semester = trim($_POST['semester'] ?? '');
        $status = trim($_POST['status'] ?? '');

        if (
            empty($tahun_ajaran) ||
            empty($semester) ||
            empty($status)
        ) {
            Response::error("Semua field wajib diisi.");
        }

        $hasil = $this->akademik->insert(
            $tahun_ajaran,
            $semester,
            $status
        );

        if (!$hasil) {
            Response::error("Gagal menambahkan data akademik.");
        }

        Response::success("Data akademik berhasil ditambahkan.");
    }

    // UPDATE
    public function update()
    {
        $id = trim($_POST['id'] ?? '');
        $tahun_ajaran = trim($_POST['tahun_ajaran'] ?? '');
        $semester = trim($_POST['semester'] ?? '');
        $status = trim($_POST['status'] ?? '');

        if (
            empty($id) ||
            empty($tahun_ajaran) ||
            empty($semester) ||
            empty($status)
        ) {
            Response::error("Semua field wajib diisi.");
        }

        $hasil = $this->akademik->update(
            $id,
            $tahun_ajaran,
            $semester,
            $status
        );

        if (!$hasil) {
            Response::error("Update akademik gagal.");
        }

        Response::success("Data akademik berhasil diupdate.");
    }

    // DELETE
    public function delete()
    {
        $id = $_GET['id'] ?? 0;

        if (empty($id)) {
            Response::error("ID tidak ditemukan.");
        }

        $hasil = $this->akademik->delete($id);

        if (!$hasil) {
            Response::error("Gagal menghapus data akademik.");
        }

        Response::success("Data akademik berhasil dihapus.");
    }
}