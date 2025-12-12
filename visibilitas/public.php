<?php

// public
class Sekolah
{
    private $namaSekolah = 'SMK ANGKASA 1';
    private $alamatSekolah = 'HALIM JKT TIMUR';

    public function dataSekolah()
    {
        echo 'sekolah aman tentram ';
    }

    public function output()
    {
        echo $this->namaSekolah . ' ' . $this->alamatSekolah . ' ' . $this->dataSekolah();
    }
}

$sekolah = new Sekolah();
$sekolah->output();
$sekolah->dataSekolah();
