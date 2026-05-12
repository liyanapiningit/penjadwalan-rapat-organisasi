<?php

require_once 'User.php';

class Admin extends User {

    // METHOD TAMBAH RAPAT + CEK BENTROK
    public function tambahRapat(
        $judul,
        $tanggal,
        $waktu,
        $tempat,
        $departemen
    ){

        // FORMAT WAKTU
        $waktu = date("H:i:s", strtotime($waktu));

        // QUERY CEK BENTROK
        $cek = "SELECT * FROM meetings
                WHERE tanggal = '$tanggal'
                AND waktu = '$waktu'
                AND tempat = '$tempat'";

        $hasil = $this->conn->query($cek);

        // JIKA ADA JADWAL YANG SAMA
        if($hasil && $hasil->num_rows > 0){

            return false;

        }

        // INSERT DATA RAPAT
        $query = "INSERT INTO meetings
        (judul_rapat, tanggal, waktu, tempat, departemen_id)

        VALUES

        ('$judul','$tanggal','$waktu','$tempat','$departemen')";

        return $this->conn->query($query);
    }

    // METHOD HAPUS RAPAT
    public function hapusRapat($id){

        $query = "DELETE FROM meetings
                  WHERE id='$id'";

        return $this->conn->query($query);
    }
}

?>