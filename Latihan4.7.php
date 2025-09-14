<?php
class Perulangan{
    public function loop(){
        for($i = 15; $i > 0; $i--){
            echo $i;
            echo "<br/>";
        }
    }

    public function loop1(){
        for ($baris=1; $baris <=6; $baris++) {
            for ($kolom=1; $kolom < $baris; $kolom++) {
                echo $kolom."&nbsp;";
            }
            echo "<br/>";
        }
    }

    public function loop2(){
        for ($baris=1; $baris <=6; $baris++) {
            for ($kolom=1; $kolom < $baris; $kolom++) {
                echo "*"."&nbsp;";
            }
            echo "<br/>";
        }
    }
}

$ObjekPerulangan = new Perulangan();
echo "Jenis Perulangan Lainnya "."<br />";
echo $ObjekPerulangan->loop()."<br />";

echo "Jenis Perulangan 1 "."<br />";
echo $ObjekPerulangan->loop1()."<br />";

echo "Jenis Perulangan 2 "."<br />";
echo $ObjekPerulangan->loop2()."<br />";
?>
