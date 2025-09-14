<?php
// Buat class Mahasiswa
class Mahasiswa {
    private $nama;
    private $kelas;
    private $matkul;
    private $nilai;

    // Setter
    public function setMahasiswa($nama, $kelas, $matkul, $nilai) {
        $this->nama = $nama;
        $this->kelas = $kelas;
        $this->matkul = $matkul;
        $this->nilai = $nilai;
    }

    // Getter
    public function getNama() {
        return $this->nama;
    }

    public function getKelas() {
        return $this->kelas;
    }

    public function getMatkul() {
        return $this->matkul;
    }

    public function getNilai() {
        return $this->nilai;
    }

    // Cek kelulusan
    public function statusKuis() {
        if ($this->nilai >= 70) {
            return "Lulus Kuis";
        } else {
            return "Tidak Lulus Kuis";
        }
    }
}

// Array data mahasiswa
$dataMahasiswa = [
    ["Aditya", "SI 2", "Pemrograman Berorientasi Objek", 80],
    ["Shinta", "SI 2", "Pemrograman Berorientasi Objek", 75],
    ["Ineu", "SI 2", "Pemrograman Berorientasi Objek", 55],
];

// Tampilkan data menggunakan perulangan
foreach ($dataMahasiswa as $data) {
    $mhs = new Mahasiswa();
    $mhs->setMahasiswa($data[0], $data[1], $data[2], $data[3]);

    echo "<hr>";
    echo "Nama : " . $mhs->getNama() . "<br>";
    echo "Kelas : " . $mhs->getKelas() . "<br>";
    echo "Mata Kuliah : " . $mhs->getMatkul() . "<br>";
    echo "Nilai : " . $mhs->getNilai() . "<br>";
    echo $mhs->statusKuis() . "<br>";
}
?>
