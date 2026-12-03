<?php

class Mobil
{
    public $merk;
    public $warna;
    public $tahun;

    public function __construct($merk, $warna, $tahun)
    {
        $this->merk = $merk;
        $this->warna = $warna;
        $this->tahun = $tahun;
    }

    public function tampilkanInfo()
    {
        return "Mobil $this->merk, warna $this->warna, tahun $this->tahun";
    }
}
?>