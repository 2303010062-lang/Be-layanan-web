<?php

require_once __DIR__ . "/../model/Nilai.php";
require_once __DIR__ . "/../helper/Response.php";

class NilaiController
{
    private $nilai;

    public function __construct()
    {
        $this->nilai = new Nilai();
    }

    // ==========================
    // GET ALL
    // ==========================
    public function index()
    {
        $data = $this->nilai->getAll();

        Response::success(
            "Data nilai berhasil diambil.",
            $data
        );
    }

    // ==========================
    // GET BY ID
    // ==========================
    public function show()
    {
        $id = $_GET['id'] ?? 0;

        $data = $this->nilai->getById($id);

        if (!$data) {
            Response::error("Data nilai tidak ditemukan.");
        }

        Response::success(
            "Data nilai ditemukan.",
            $data
        );
    }

    // ==========================
    // INSERT
    // ==========================
    public function store()
    {
        $mahasiswa_id = trim($_POST['mahasiswa_id'] ?? '');
        $matkul_id = trim($_POST['matkul_id'] ?? '');
        $dosen_id = trim($_POST['dosen_id'] ?? '');
        $nilai_angka = trim($_POST['nilai_angka'] ?? '');
        $nilai_huruf = trim($_POST['nilai_huruf'] ?? '');

        if (
            empty($mahasiswa_id) ||
            empty($matkul_id) ||
            empty($dosen_id) ||
            $nilai_angka === '' ||
            empty($nilai_huruf)
        ) {
            Response::error("Semua field wajib diisi.");
        }

        $hasil = $this->nilai->insert(
            $mahasiswa_id,
            $matkul_id,
            $dosen_id,
            $nilai_angka,
            $nilai_huruf
        );

        if (!$hasil) {
            Response::error("Gagal menambahkan nilai.");
        }

        Response::success("Nilai berhasil ditambahkan.");
    }

    // ==========================
    // UPDATE
    // ==========================
    public function update()
    {
        $id = trim($_POST['id'] ?? '');
        $mahasiswa_id = trim($_POST['mahasiswa_id'] ?? '');
        $matkul_id = trim($_POST['matkul_id'] ?? '');
        $dosen_id = trim($_POST['dosen_id'] ?? '');
        $nilai_angka = trim($_POST['nilai_angka'] ?? '');
        $nilai_huruf = trim($_POST['nilai_huruf'] ?? '');

        if (
            empty($id) ||
            empty($mahasiswa_id) ||
            empty($matkul_id) ||
            empty($dosen_id) ||
            $nilai_angka === '' ||
            empty($nilai_huruf)
        ) {
            Response::error("Semua field wajib diisi.");
        }

        $hasil = $this->nilai->update(
            $id,
            $mahasiswa_id,
            $matkul_id,
            $dosen_id,
            $nilai_angka,
            $nilai_huruf
        );

        if (!$hasil) {
            Response::error("Update nilai gagal.");
        }

        Response::success("Data nilai berhasil diupdate.");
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

        $hasil = $this->nilai->delete($id);

        if (!$hasil) {
            Response::error("Gagal menghapus nilai.");
        }

        Response::success("Data nilai berhasil dihapus.");
    }
}