<?php

class Department {

    private $nama_departemen;

    public function setNama($nama){
        $this->nama_departemen = $nama;
    }

    public function getNama(){
        return $this->nama_departemen;
    }
}
?>