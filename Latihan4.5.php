<?php

class Kendaraan {
    private $merek;
    private $jmlroda;
    private $harga;
    private $warna;
    private $bahanbakar;
    private $tahun;

    function setMerek($merek) {
        $this->merek = $merek;
    }
    function setjmlRoda($jmlroda) {
        $this->jmlroda = $jmlroda;
    }
    function setHarga($harga) {
        $this->harga = $harga;
    }
    function setWarna($warna) {
        $this->warna = $warna;
    }
    function setBhnBakar($bahanbakar) {
        $this->bahanbakar = $bahanbakar;
    }
    function setTahun($tahun) {
        $this->tahun = $tahun;
    }
    function getMerek() {
        return $this->merek;
    }
    function getjmlRoda() {
        return $this->jmlroda;
    }
    function getHarga() {
        return $this->harga;
    }
    function getWarna() {
        return $this->warna;
    }
    function getBhnBakar() {
        return $this->bahanbakar;
    }

    function getTahun() {
        return $this->tahun;
    }

    function statusHarga() {
        if ($this->harga > 50000000) {
            return "Mahal";
        } else {
            return "Murah";
        }
    }

    function dapatSubsidi() {
        if ($this->bahanbakar == "Premium") {
            return "Ya";
        } else {
            return "Tidak";
        }
    }

    function hargaSecondKendaraan() {
        $tahunSekarang = date("Y");
        $umur = $tahunSekarang - $this->tahun;
        $penurunan = $this->harga * 0.05 * $umur;
        $hargaSecond = $this->harga - $penurunan;
        return ($hargaSecond > 0) ? $hargaSecond : 0;
    }
}

// Array data kendaraan
$Data1 = array('Toyota Yaris','4','160000000','Merah','Pertamax','2014');
$Data2 = array('Honda Scoopy','2','13000000','Putih','Premium','2005');
$Data3 = array('Isuzu Panther','4','40000000','Hitam','Solar','1994');

// Proses assignment data ke dalam objek kendaraan
for($i = 1; $i <= 3; $i++) {
    for($h = 0; $h <= 5; $h++) {
        ${"kendaraan$i"} = new Kendaraan();
        ${"kendaraan$i"}->setMerek(${"Data$i"}[0]);
        ${"kendaraan$i"}->setjmlRoda(${"Data$i"}[1]);
        ${"kendaraan$i"}->setHarga(${"Data$i"}[2]);
        ${"kendaraan$i"}->setWarna(${"Data$i"}[3]);
        ${"kendaraan$i"}->setBhnBakar(${"Data$i"}[4]);
        ${"kendaraan$i"}->setTahun(${"Data$i"}[5]);
    }
}

// Menampilkan hasil
for($i = 1; $i <= 3; $i++) {
    echo "\\Kendaraan$i<br>" .
        ${"kendaraan$i"}->getMerek()."<br>" .
        ${"kendaraan$i"}->getjmlRoda()."<br>" .
        ${"kendaraan$i"}->getHarga()."<br>" .
        ${"kendaraan$i"}->getWarna()."<br>" .
        ${"kendaraan$i"}->getBhnBakar()."<br>" .
        ${"kendaraan$i"}->getTahun()."<br>" .
        ${"kendaraan$i"}->statusHarga()."<br>" .
        ${"kendaraan$i"}->dapatSubsidi()."<br>" .
        ${"kendaraan$i"}->hargaSecondKendaraan()."<br><br>";
}
?>
