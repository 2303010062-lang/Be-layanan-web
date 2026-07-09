<?php

require_once __DIR__ . "/../config/koneksi.php";

class Dosen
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
        $sql = "SELECT * FROM dosen ORDER BY id DESC";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ==========================
    // GET BY ID
    // ==========================
    public function getById($id)
    {
        $sql = "SELECT * FROM dosen WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // ==========================
    // INSERT
    // ==========================
    public function insert($user_id, $nidn, $nama, $prodi, $no_hp)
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
    // UPDATE
    // ==========================
    public function update($id, $nidn, $nama, $prodi, $no_hp)
    {
        $sql = "UPDATE dosen
                SET
                    nidn = ?,
                    nama = ?,
                    prodi = ?,
                    no_hp = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssi",
            $nidn,
            $nama,
            $prodi,
            $no_hp,
            $id
        );

        return $stmt->execute();
    }

    // ==========================
    // DELETE
    // ==========================
    public function delete($id)
    {
        $sql = "DELETE FROM dosen WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}