<?php

require_once __DIR__ . "/../config/koneksi.php";

class User
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // ==========================
    // LOGIN
    // ==========================
    public function login($username)
    {
        $sql = "SELECT * FROM users WHERE username = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // ==========================
    // CEK USERNAME
    // ==========================
    public function cekUsername($username)
    {
        $sql = "SELECT id FROM users WHERE username = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }

    // ==========================
    // CEK EMAIL
    // ==========================
    public function cekEmail($email)
    {
        $sql = "SELECT id FROM users WHERE email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }

    // ==========================
    // CEK NIDN
    // ==========================
    public function cekNidn($nidn)
    {
        $sql = "SELECT id FROM dosen WHERE nidn = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $nidn);
        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }

    // ==========================
    // REGISTER USER
    // ==========================
    public function registerUser($nama, $username, $email, $password, $role)
    {
        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users
                (nama, username, email, password, role)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "sssss",
            $nama,
            $username,
            $email,
            $password,
            $role
        );

        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }

        return false;
    }

    // ==========================
    // REGISTER DOSEN
    // ==========================
    public function registerDosen($user_id, $nidn, $nama, $prodi, $no_hp)
    {
        $sql = "INSERT INTO dosen
                (user_id, nidn, nama, prodi, no_hp)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "issss",
            $user_id,
            $nidn,
            $nama,
            $prodi,
            $no_hp
        );

        return $stmt->execute();
    }

    // ==========================
    // REGISTER MAHASISWA
    // ==========================
    public function registerMahasiswa(
        $user_id,
        $nim,
        $nama,
        $angkatan,
        $semester,
        $prodi,
        $kelas,
        $email,
        $no_hp
    ) {
        $sql = "INSERT INTO mahasiswa
                (
                    user_id,
                    nim,
                    nama,
                    angkatan,
                    semester,
                    prodi,
                    kelas,
                    email,
                    no_hp
                )
                VALUES
                (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "isssissss",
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

        return $stmt->execute();
    }
}
