<?php

require_once __DIR__ . "/../config/koneksi.php";

class Akademik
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
        $sql = "SELECT * FROM akademik ORDER BY id DESC";
        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // GET BY ID
    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM akademik WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // INSERT
    public function insert($tahun_ajaran, $semester, $status)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO akademik (tahun_ajaran, semester, status)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param(
            "sss",
            $tahun_ajaran,
            $semester,
            $status
        );

        return $stmt->execute();
    }

    // UPDATE
    public function update($id, $tahun_ajaran, $semester, $status)
    {
        $stmt = $this->conn->prepare(
            "UPDATE akademik
             SET tahun_ajaran=?, semester=?, status=?
             WHERE id=?"
        );

        $stmt->bind_param(
            "sssi",
            $tahun_ajaran,
            $semester,
            $status,
            $id
        );

        return $stmt->execute();
    }

    // DELETE
    public function delete($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM akademik WHERE id=?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}