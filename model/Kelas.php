<?php

require_once __DIR__ . "/../config/koneksi.php";

class Kelas
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // GET ALL
    public function getAll()
    {
        $sql = "SELECT * FROM kelas ORDER BY id DESC";
        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // GET BY ID
    public function getById($id)
    {
        $sql = "SELECT * FROM kelas WHERE id=?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // INSERT
    public function insert($nama_kelas, $prodi, $angkatan)
    {
        $sql = "INSERT INTO kelas
                (nama_kelas, angkatan, prodi)
                VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sis",
            $nama_kelas,
            $angkatan,
            $prodi
        );

        return $stmt->execute();
    }

    // UPDATE
    public function update($id, $nama_kelas, $prodi, $angkatan)
    {
        $sql = "UPDATE kelas
                SET
                    nama_kelas=?,
                    angkatan=?,
                    prodi=?
                WHERE id=?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sisi",
            $nama_kelas,
            $angkatan,
            $prodi,
            $id
        );

        return $stmt->execute();
    }

    // DELETE
    public function delete($id)
    {
        $sql = "DELETE FROM kelas WHERE id=?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}