<?php
// Contoh 1
$i = 0;
while ($i < 101) {
    echo $i;
    echo "<br><br>";
    $i = $i + 10;
}
?>


<?php
// Contoh 2
$a = 1;
while ($a < 11) {
    $b = 1;
    while ($b < 11) {
        echo $b . ", ";
        $b++;
    }
    $a++;
    echo "<br><br>";
}
?>



<?php
// contoh 3
$a = 1;
while($a < 11)
{
    if ($a == 7) {
        $a++;
        continue;
    }
    echo $a;
    $a++;
}
?>
