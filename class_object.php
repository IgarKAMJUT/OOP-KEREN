<?php
class dataPribadi
{
    public $namaLengkap;
    public $alamat;
    public $umur;
    public $email;

    // fungsi buat set data pribadi
    function set_name($namaLengkap)
    {
        $this->namaLengkap = $namaLengkap;
    }
    function set_alamat($alamat)
    {
        $this->alamat = $alamat;
    }
    function set_umur($umur)
    {
        $this->umur = $umur;
    }
    function set_email($email)
    {
        $this->email = $email;
    }

    // fungsi buat get output data pribadi
    function get_name()
    {
        return $this->namaLengkap;
    }
    function get_alamat()
    {
        return $this->alamat;
    }
    function get_umur()
    {
        return $this->umur;
    }
    function get_email()
    {
        return $this->email;
    }
}

$dataPribadi = new dataPribadi();
$dataPribadi->set_name('SMK Angkasa 1');
$dataPribadi->set_email('smkangkasa@email.com');

echo $dataPribadi->get_name() . '<br>';
echo $dataPribadi->get_email();
