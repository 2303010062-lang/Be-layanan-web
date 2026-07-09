<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "sistem_akademik";

    public function connect()
    {
        $conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->db
        );

        if ($conn->connect_error) {
            die("Koneksi Database Gagal : " . $conn->connect_error);
        }

        $conn->set_charset("utf8");

        return $conn;
    }
}