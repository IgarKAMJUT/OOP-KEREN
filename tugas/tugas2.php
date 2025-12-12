<?php

class Pegawai
{
    public $nama_lengkap;
    private $nomor_induk;
    protected $jabatan;

    public function __construct($nama_lengkap, $nomor_induk, $jabatan)
    {
        $this->nama_lengkap = $nama_lengkap;
        $this->nomor_induk = $nomor_induk;
        $this->jabatan = $jabatan;
    }

    public function setDataJabatan($jabatan)
    {
        $this->jabatan = $jabatan;
    }

    public function getDataPegawai()
    {
        echo 'Nama pegawai ' . $this->nama_lengkap . '</br>';
        echo 'Jabatan sebagai ' . $this->jabatan . ' </br>';
    }
    public function getDataNomorInduk()
    {
        echo 'Nomor induk pegawai : ' . $this->nomor_induk . '</br>';
    }
}

$pegawai = new Pegawai('Beyourself', '120021', 'Operator');

$pegawai->setDataJabatan('Supervisor');
$pegawai->getDataPegawai();
$pegawai->getDataNomorInduk();

echo $pegawai->nama_lengkap;
