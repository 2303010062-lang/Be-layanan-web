<?php

require_once __DIR__ . "/../config/koneksi.php";

class Mahasiswa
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
        $sql = "SELECT * FROM mahasiswa ORDER BY id DESC";

        return $this->conn
            ->query($sql)
            ->fetch_all(MYSQLI_ASSOC);
    }

    // ==========================
    // GET BY ID
    // ==========================
    public function getById($id)
    {
        $sql = "SELECT * FROM mahasiswa WHERE id=?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i",$id);

        $stmt->execute();

        return $stmt
            ->get_result()
            ->fetch_assoc();
    }

    // ==========================
    // INSERT
    // ==========================
    public function insert(
        $user_id,
        $nim,
        $nama,
        $angkatan,
        $semester,
        $prodi,
        $kelas,
        $email,
        $no_hp
    )
    {

        $sql="INSERT INTO mahasiswa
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

        (?,?,?,?,?,?,?,?,?)";

        $stmt=$this->conn->prepare($sql);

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

    // ==========================
    // UPDATE
    // ==========================
    public function update(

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

    ){

        $sql="UPDATE mahasiswa SET

        nama=?,
        angkatan=?,
        semester=?,
        prodi=?,
        kelas=?,
        email=?,
        no_hp=?,
        status=?,
        ipk=?

        WHERE id=?";

        $stmt=$this->conn->prepare($sql);

        $stmt->bind_param(

            "ssisssssdi",

            $nama,
            $angkatan,
            $semester,
            $prodi,
            $kelas,
            $email,
            $no_hp,
            $status,
            $ipk,
            $id

        );

        return $stmt->execute();

    }

    // ==========================
    // DELETE
    // ==========================
    public function delete($id)
    {

        $sql="DELETE FROM mahasiswa WHERE id=?";

        $stmt=$this->conn->prepare($sql);

        $stmt->bind_param("i",$id);

        return $stmt->execute();

    }

}