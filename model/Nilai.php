<?php

require_once __DIR__ . "/../config/koneksi.php";

class Nilai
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
        $sql = "SELECT * FROM nilai ORDER BY id DESC";
        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // GET BY ID
    public function getById($id)
    {
        $sql = "SELECT * FROM nilai WHERE id=?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // INSERT
    public function insert($mahasiswa_id, $matkul_id, $dosen_id, $nilai_angka, $nilai_huruf)
    {
        $sql = "INSERT INTO nilai
                (mahasiswa_id, matkul_id, dosen_id, nilai_angka, nilai_huruf)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "iiids",
            $mahasiswa_id,
            $matkul_id,
            $dosen_id,
            $nilai_angka,
            $nilai_huruf
        );

        return $stmt->execute();
    }

    // UPDATE
    public function update($id, $mahasiswa_id, $matkul_id, $dosen_id, $nilai_angka, $nilai_huruf)
    {
        $sql = "UPDATE nilai
                SET
                    mahasiswa_id=?,
                    matkul_id=?,
                    dosen_id=?,
                    nilai_angka=?,
                    nilai_huruf=?
                WHERE id=?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "iiidsi",
            $mahasiswa_id,
            $matkul_id,
            $dosen_id,
            $nilai_angka,
            $nilai_huruf,
            $id
        );

        return $stmt->execute();
    }

    // DELETE
    public function delete($id)
    {
        $sql = "DELETE FROM nilai WHERE id=?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}