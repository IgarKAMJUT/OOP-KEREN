<?php

class Mobil
{
    // property
    public $type = 'Pickup ';
    public $roda = 'Beroda 4';

    // method
    public function bergerak($arah = 'depan')
    {
        echo 'Sebuah kendaraan ' . $this->type . ' ' . $this->roda . ' melaju ke arah ' . $arah;
    }
}

$kendaraan = new Mobil();
// get property
echo $kendaraan->type;
echo $kendaraan->roda;
echo '<br>';

// get method
echo $kendaraan->bergerak('samping');
