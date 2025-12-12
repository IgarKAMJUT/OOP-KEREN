<?php
class dataPribadi
{
    public $namaLengkap;
    public $alamat;
    public $umur;
    public $email;

    // fungsi buat set data pribadi
    public function set_dataPribadi($namaLengkap, $alamat, $umur, $email)
    {
        $this->namaLengkap = $namaLengkap;
        $this->alamat = $alamat;
        $this->umur = $umur;
        $this->email = $email;
    }

    // fungsi buat get output data pribadi
    function get_dataPribadi()
    {
        return 'Nama saya ' . $this->namaLengkap . ', alamat ' . $this->alamat .
            ', usia saya ' . $this->umur . ', untuk emailnya : ' . $this->email;
    }
}

$dataPribadi = new dataPribadi();
$dataPribadi->set_dataPribadi('SMK Angkasa 1', 'Jakarta Timur', 20, 'smkangkasa@email.com');

echo $dataPribadi->get_dataPribadi();
