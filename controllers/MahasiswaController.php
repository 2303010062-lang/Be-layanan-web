<?php

require_once __DIR__ . "/../model/Mahasiswa.php";
require_once __DIR__ . "/../helper/Response.php";

class MahasiswaController
{
    private $mahasiswa;

    public function __construct()
    {
        $this->mahasiswa = new Mahasiswa();
    }

    // ==========================
    // GET ALL
    // ==========================
    public function index()
    {
        $data = $this->mahasiswa->getAll();

        Response::success(
            "Data mahasiswa berhasil diambil.",
            $data
        );
    }

    // ==========================
    // GET BY ID
    // ==========================
    public function show()
    {
        $id = $_GET['id'] ?? 0;

        $data = $this->mahasiswa->getById($id);

        if (!$data) {
            Response::error("Data tidak ditemukan.");
        }

        Response::success(
            "Data mahasiswa ditemukan.",
            $data
        );
    }

    // ==========================
    // INSERT
    // ==========================
    public function store()
    {
        $user_id   = $_POST['user_id'] ?? '';
        $nim       = $_POST['nim'] ?? '';
        $nama      = $_POST['nama'] ?? '';
        $angkatan  = $_POST['angkatan'] ?? '';
        $semester  = $_POST['semester'] ?? '';
        $prodi     = $_POST['prodi'] ?? '';
        $kelas     = $_POST['kelas'] ?? '';
        $email     = $_POST['email'] ?? '';
        $no_hp     = $_POST['no_hp'] ?? '';

        if (
            empty($user_id) ||
            empty($nim) ||
            empty($nama)
        ) {
            Response::error("Data belum lengkap.");
        }

        $hasil = $this->mahasiswa->insert(
            $user_id,
            $nim,
            $nama,
            $angkatan,
            $semester,
            $prodi,
            $kelas,
            $email,
            $no_hp
        );

        if (!$hasil) {
            Response::error("Gagal menambah mahasiswa.");
        }

        Response::success("Mahasiswa berhasil ditambahkan.");
    }

    // ==========================
    // UPDATE
    // ==========================
    public function update()
    {
        $id         = $_POST['id'] ?? '';
        $nama       = $_POST['nama'] ?? '';
        $angkatan   = $_POST['angkatan'] ?? '';
        $semester   = $_POST['semester'] ?? '';
        $prodi      = $_POST['prodi'] ?? '';
        $kelas      = $_POST['kelas'] ?? '';
        $email      = $_POST['email'] ?? '';
        $no_hp      = $_POST['no_hp'] ?? '';
        $status     = $_POST['status'] ?? '';
        $ipk        = $_POST['ipk'] ?? '';

        $hasil = $this->mahasiswa->update(
            $id,
            $nama,
            $angkatan,
            $semester,
            $prodi,
            $kelas,
            $email,
            $no_hp,
            $status,
            $ipk
        );

        if (!$hasil) {
            Response::error("Update gagal.");
        }

        Response::success("Update berhasil.");
    }

    // ==========================
    // DELETE
    // ==========================
    public function delete()
    {
        $id = $_GET['id'] ?? 0;

        $hasil = $this->mahasiswa->delete($id);

        if (!$hasil) {
            Response::error("Hapus gagal.");
        }

        Response::success("Mahasiswa berhasil dihapus.");
    }
}