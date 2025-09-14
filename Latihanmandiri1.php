<?php
// Class untuk perhitungan angsuran
class Angsuran {
    private $pinjaman;
    private $bunga;
    private $lama;

    // Setter
    public function setData($pinjaman, $bunga, $lama) {
        $this->pinjaman = $pinjaman;
        $this->bunga = $bunga;
        $this->lama = $lama;
    }

    // Getter
    public function getPinjaman() {
        return $this->pinjaman;
    }

    public function getBunga() {
        return $this->bunga;
    }

    public function getLama() {
        return $this->lama;
    }

    // Hitung angsuran per bulan
    public function hitungAngsuran() {
        $angsuranPokok = $this->pinjaman / $this->lama;
        $bungaAwal = ($this->pinjaman * $this->bunga) / 100;

        echo "<h4>Latihan 4</h4>";
        echo "TOKO PEGADAIAN SYARIAH<br>";
        echo "Jl Keadilan No 16<br>";
        echo "Telp 732746238<br><br>";
        echo "<strong>Program Penghitung Besaran Angsuran Hutang</strong><br>";
        echo "Besaran <u>Pinjaman</u> : Rp." . number_format($this->pinjaman, 0, ',', '.') . ";<br>";
        echo "Masukan Besaran <u>Bunga (%)</u> : " . $this->bunga . "<br>";
        echo "Lama Angsuran (<u>bulan</u>) : " . $this->lama . "<br><br>";

        // Loop angsuran per bulan
        for ($i = 1; $i <= $this->lama; $i++) {
            $bungaBulan = $bungaAwal - (($i - 1) * ($bungaAwal / $this->lama));
            $totalAngsuran = $angsuranPokok + $bungaBulan;

            $namaBulan = [
                1 => 'pertama',
                2 => 'kedua',
                3 => 'ketiga',
                4 => 'keempat',
                5 => 'kelima',
                6 => 'keenam',
                7 => 'ketujuh',
                8 => 'kedelapan',
                9 => 'kesembilan',
                10 => 'kesepuluh',
                11 => 'kesebelas',
                12 => 'kedua belas',
            ];

            echo "Angsuran <u>" . $namaBulan[$i] . "</u> : " .
                number_format($angsuranPokok, 0, ',', '.') . " + " .
                number_format($bungaBulan, 0, ',', '.') . " = " .
                number_format($totalAngsuran, 0, ',', '.') . "<br>";
        }
    }
}

// Input data
$angsuran = new Angsuran();
$angsuran->setData(1000000, 10, 5); // pinjaman, bunga, lama angsuran

// Output
$angsuran->hitungAngsuran();
?>
