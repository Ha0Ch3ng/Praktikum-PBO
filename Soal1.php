<?php
$uts = 80;
$uas = 91;
$tugas = 86;
 function HitungNilaiAkhir($uts, $uas, $tugas){
    $nilaiAkhir = ($uts * 0.3) + ($uas * 0.4) + ($tugas * 0.3);
    return $nilaiAkhir;
 }

 $total = HitungNilaiAkhir($uts, $uas, $tugas);
 echo $total;
 
 ?>