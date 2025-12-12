<?php

// menggunakan nama class
// menggunakan keyword self
// menggunakan keyword static

class Atlet
{
    public static $olahraga = 'Marathon';
    public static $cabang = 'Kebugaran Jasmani';
    public static $kejuaraan = 'Kompetisi Nasional';

    public static function lari()
    {
        echo 'Atlet berlari marathon';
    }

    public function namaOlahraga()
    {
        echo Atlet::$olahraga;
    }

    public function namaCabang()
    {
        echo self::$cabang;
    }

    public function namaKejuaraan()
    {
        echo static::$kejuaraan;
    }
}

$atlet = new Atlet();
echo $atlet->namaOlahraga() . '<br>';
echo $atlet->namaCabang() . '<br>';
echo $atlet->namaKejuaraan() . '<br>';

// echo Atlet::$olahraga . '<br>';
// echo Atlet::$cabang . '<br>';
echo Atlet::lari();
