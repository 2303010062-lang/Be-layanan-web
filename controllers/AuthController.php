<?php

require_once __DIR__ . "/../model/User.php";
require_once __DIR__ . "/../helper/Response.php";

class AuthController
{
    private $user;

    public function __construct()
    {
        $this->user = new User();
    }

    // ==========================
    // LOGIN
    // ==========================
    public function login()
    {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($username) || empty($password)) {
            Response::error("Username dan Password wajib diisi.");
        }

        $user = $this->user->login($username);

        if (!$user) {
            Response::error("User tidak ditemukan.");
        }

        if (!password_verify($password, $user['password'])) {
            Response::error("Password salah.");
        }

        unset($user['password']);

        Response::success("Login berhasil.", $user);
    }

    // ==========================
    // REGISTER DOSEN
    // ==========================
    public function registerDosen()
    {
        $nama     = trim($_POST['nama'] ?? '');
        $nidn     = trim($_POST['nidn'] ?? '');
        $prodi    = trim($_POST['prodi'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $no_hp    = trim($_POST['no_hp'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (
            empty($nama) ||
            empty($nidn) ||
            empty($prodi) ||
            empty($email) ||
            empty($no_hp) ||
            empty($password)
        ) {
            Response::error("Semua field wajib diisi.");
        }

        $username = $nidn;

        if ($this->user->cekUsername($username)) {
            Response::error("Username sudah digunakan.");
        }

        if ($this->user->cekEmail($email)) {
            Response::error("Email sudah digunakan.");
        }

        if ($this->user->cekNidn($nidn)) {
            Response::error("NIDN sudah terdaftar.");
        }

        $userId = $this->user->registerUser(
            $nama,
            $username,
            $email,
            $password,
            "dosen"
        );

        if (!$userId) {
            Response::error("Gagal membuat akun.");
        }

        $hasil = $this->user->registerDosen(
            $userId,
            $nidn,
            $nama,
            $prodi,
            $no_hp
        );

        if (!$hasil) {
            Response::error("Gagal menyimpan data dosen.");
        }

        Response::success("Registrasi dosen berhasil.");
    }
}