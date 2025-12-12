<?php

class Buku
{
    // Property
    public $judulBuku;
    public $namaPenulis;
    public $tahunTerbit;
    public $penerbit;

    public function __construct($judul, $penulis, $tahun, $penerbit)
    {
        $this->judulBuku = $judul;
        $this->namaPenulis = $penulis;
        $this->tahunTerbit = $tahun;
        $this->penerbit = $penerbit;
    }

    // Method untuk menampilkan informasi buku
    public function tampilkanInformasi()
    {
        echo "Judul: $this->judulBuku<br>";
        echo "Penulis: $this->namaPenulis<br>";
        echo "Tahun Terbit: $this->tahunTerbit<br>";
        echo "Penerbit: $this->penerbit<br>";
    }
}

$buku1 = new Buku("Laskar Pelangi", "Andrea Hirata", 2005, 'Jakarta');
$buku2 = new Buku("Negeri 5 Menara", "Ahmad Fuadi", 2009, 'Jakarta');
$buku3 = new Buku("Another You", "Yoko Matsumoto", 2009, 'Jakarta');
$buku4 = new Buku("Dendam", "Akiko Miyawaki", 2009, 'Jakarta');
$buku5 = new Buku("Dark City", "Yoko Matsumoto", 2009, 'Jakarta');

// data informasi buku
$buku1->tampilkanInformasi();
echo "<hr>";
$buku2->tampilkanInformasi();
echo "<hr>";
$buku3->tampilkanInformasi();
echo "<hr>";
$buku4->tampilkanInformasi();
echo "<hr>";
$buku5->tampilkanInformasi();
echo "<hr>";
