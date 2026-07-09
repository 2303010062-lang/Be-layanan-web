<?php

require_once __DIR__ . "/../model/Tugas.php";
require_once __DIR__ . "/../helper/Response.php";

class TugasController
{
    private $tugas;

    public function __construct()
    {
        $this->tugas = new Tugas();
    }

    // GET ALL
    public function index()
    {
        $data = $this->tugas->getAll();

        Response::success("Data tugas berhasil diambil.", $data);
    }

    // GET BY ID
    public function show()
    {
        $id = $_GET['id'] ?? 0;

        $data = $this->tugas->getById($id);

        if (!$data) {
            Response::error("Data tugas tidak ditemukan.");
        }

        Response::success("Data tugas ditemukan.", $data);
    }

    // INSERT
    public function store()
    {
        $dosen_id = $_POST['dosen_id'] ?? '';
        $matkul_id = $_POST['matkul_id'] ?? '';
        $judul = trim($_POST['judul'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $deadline = trim($_POST['deadline'] ?? '');

        if (
            empty($dosen_id) ||
            empty($matkul_id) ||
            empty($judul) ||
            empty($deadline)
        ) {
            Response::error("Semua field wajib diisi.");
        }

        $hasil = $this->tugas->insert(
            $dosen_id,
            $matkul_id,
            $judul,
            $deskripsi,
            $deadline
        );

        if (!$hasil) {
            Response::error("Gagal menambahkan tugas.");
        }

        Response::success("Tugas berhasil ditambahkan.");
    }

    // UPDATE
    public function update()
    {
        $id = $_POST['id'] ?? '';
        $dosen_id = $_POST['dosen_id'] ?? '';
        $matkul_id = $_POST['matkul_id'] ?? '';
        $judul = trim($_POST['judul'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $deadline = trim($_POST['deadline'] ?? '');

        if (
            empty($id) ||
            empty($dosen_id) ||
            empty($matkul_id) ||
            empty($judul) ||
            empty($deadline)
        ) {
            Response::error("Semua field wajib diisi.");
        }

        $hasil = $this->tugas->update(
            $id,
            $dosen_id,
            $matkul_id,
            $judul,
            $deskripsi,
            $deadline
        );

        if (!$hasil) {
            Response::error("Update tugas gagal.");
        }

        Response::success("Tugas berhasil diupdate.");
    }

    // DELETE
    public function delete()
    {
        $id = $_GET['id'] ?? 0;

        if (empty($id)) {
            Response::error("ID tidak ditemukan.");
        }

        $hasil = $this->tugas->delete($id);

        if (!$hasil) {
            Response::error("Gagal menghapus tugas.");
        }

        Response::success("Tugas berhasil dihapus.");
    }
}