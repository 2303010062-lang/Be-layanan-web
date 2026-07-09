<?php

require_once __DIR__ . "/../config/koneksi.php";

class MataKuliah
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // ==========================
    // GET ALL
    // ==========================
    public function getAll()
    {
        $sql = "SELECT * FROM mata_kuliah ORDER BY id DESC";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ==========================
    // GET BY ID
    // ==========================
    public function getById($id)
    {
        $sql = "SELECT * FROM mata_kuliah WHERE id=?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // ==========================
    // INSERT
    // ==========================
    public function insert($kode_mk, $nama_mk, $sks, $semester)
    {
        $sql = "INSERT INTO mata_kuliah
                (kode_mk, nama_mk, sks, semester)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssii",
            $kode_mk,
            $nama_mk,
            $sks,
            $semester
        );

        return $stmt->execute();
    }

    // ==========================
    // UPDATE
    // ==========================
    public function update($id, $kode_mk, $nama_mk, $sks, $semester)
    {
        $sql = "UPDATE mata_kuliah
                SET
                    kode_mk=?,
                    nama_mk=?,
                    sks=?,
                    semester=?
                WHERE id=?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssiii",
            $kode_mk,
            $nama_mk,
            $sks,
            $semester,
            $id
        );

        return $stmt->execute();
    }

    // ==========================
    // DELETE
    // ==========================
    public function delete($id)
    {
        $sql = "DELETE FROM mata_kuliah WHERE id=?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}