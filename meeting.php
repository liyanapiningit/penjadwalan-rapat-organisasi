<?php

class Meeting {

    private $judul;
    private $tanggal;
    private $waktu;
    private $tempat;

    public function setJudul($judul){
        $this->judul = $judul;
    }

    public function getJudul(){
        return $this->judul;
    }

    public function setTanggal($tanggal){
        $this->tanggal = $tanggal;
    }

    public function getTanggal(){
        return $this->tanggal;
    }
}
?>