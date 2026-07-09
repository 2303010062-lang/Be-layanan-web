<?php

require_once __DIR__ . "/../config/koneksi.php";

class Tugas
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
        $sql = "SELECT * FROM tugas ORDER BY id DESC";
        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // GET BY ID
    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM tugas WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // INSERT
    public function insert($dosen_id, $matkul_id, $judul, $deskripsi, $deadline)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO tugas
            (dosen_id, matkul_id, judul, deskripsi, deadline)
            VALUES (?,?,?,?,?)"
        );

        $stmt->bind_param(
            "iisss",
            $dosen_id,
            $matkul_id,
            $judul,
            $deskripsi,
            $deadline
        );

        return $stmt->execute();
    }

    // UPDATE
    public function update($id, $dosen_id, $matkul_id, $judul, $deskripsi, $deadline)
    {
        $stmt = $this->conn->prepare(
            "UPDATE tugas SET
            dosen_id=?,
            matkul_id=?,
            judul=?,
            deskripsi=?,
            deadline=?
            WHERE id=?"
        );

        $stmt->bind_param(
            "iisssi",
            $dosen_id,
            $matkul_id,
            $judul,
            $deskripsi,
            $deadline,
            $id
        );

        return $stmt->execute();
    }

    // DELETE
    public function delete($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM tugas WHERE id=?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}