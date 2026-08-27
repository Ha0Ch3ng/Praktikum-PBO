<?php
class PersegiPanjang{
    public $panjang;
    public $lebar;

    public function luas(){
        return $this->panjang * $this->lebar;

    }
}

$kotak = new PersegiPanjang();
$kotak-> panjang = 28;
$kotak-> lebar = 8;
 
echo $kotak->luas();
?>