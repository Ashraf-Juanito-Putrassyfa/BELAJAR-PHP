<?php
$bilangan = 100;
$pembagi = 3;
$hasilbagi = $bilangan / $pembagi;
$sisabagi = $bilangan % $pembagi;

echo $bilangan . " dibagi dengan " . $pembagi . " adalah " . $hasilbagi . " sisa "
?>

<?php

$saldoawal = 1000000;
$bunga = 0.03;
$bulan = 11;
$saldoakhir = $saldoawal - $bunga * $bulan;

echo "saldo akhir setelah " . $bulan . "bulan adalah: Rp " . $saldoakhir . ",-";