<?php

class BangunRuang {
    private $jenis, $sisi, $jari, $tinggi;

    public function __construct($jenis, $sisi, $jari, $tinggi) {
        $this->jenis = $jenis;
        $this->sisi = $sisi;
        $this->jari = $jari;
        $this->tinggi = $tinggi;
    }

    // Getter
    public function getJenis() {
        return $this->jenis;
    }

    public function getSisi() {
        return $this->sisi;
    }

    public function getJari() {
        return $this->jari;
    }

    public function getTinggi() {
        return $this->tinggi;
    }

    // Fungsi menghitung volume
    public function getVolume() {
        switch (strtolower($this->jenis)) {
            case "bola":
                return (4/3) * pi() * pow($this->jari, 3);
            case "kerucut":
                return (1/3) * pi() * pow($this->jari, 2) * $this->tinggi;
            case "limas segi empat":
                return (1/3) * pow($this->sisi, 2) * $this->tinggi;
            case "kubus":
                return pow($this->sisi, 3);
            case "tabung":
                return pi() * pow($this->jari, 2) * $this->tinggi;
            default:
                return 0;
        }
    }
}

// Data array bangun ruang
$bangunRuangList = [
    new BangunRuang("Bola", 0, 7, 0),
    new BangunRuang("Kerucut", 0, 14, 10),
    new BangunRuang("Limas Segi Empat", 8, 0, 24),
    new BangunRuang("Kubus", 30, 0, 0),
    new BangunRuang("Tabung", 0, 7, 10),
];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Volume Bangun Ruang</title>
    <style>
        table {
            border-collapse: collapse;
            width: 45%;
            margin: 18px auto;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px 10px;
            text-align: center;
        }
        th {
            background-color: #ffa6caff;
            color: white;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Volume Bangun Ruang</h2>
    <table>
        <tr>
            <th>Jenis Bangun Ruang</th>
            <th>Sisi</th>
            <th>Jari-jari</th>
            <th>Tinggi</th>
            <th>Volume</th>
        </tr>

        <?php
        foreach ($bangunRuangList as $bangun) {
            echo "<tr>";
            echo "<td>" . $bangun->getJenis() . "</td>";
            echo "<td>" . $bangun->getSisi() . "</td>";
            echo "<td>" . $bangun->getJari() . "</td>";
            echo "<td>" . $bangun->getTinggi() . "</td>";
            echo "<td>" . round($bangun->getVolume(), 10) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
