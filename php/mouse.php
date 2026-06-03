<?php
class Mouse
{
    var $warna;
    var $jumlah_tombol;
    var $jumlah_baterai;

//method klik
    function klik(){
        echo "Mouse diklik";
    }
    
//method detail
    function detail(){
        echo "warna : ".$this->warna."<br>";
        echo "jumlah_tombol : ".$this->jumlah_tombol."<br>";
        echo "jumlah_baterai : ".$this->jumlah_baterai."<br>";
        echo "<br>";
    }
}

$mouse1 = new Mouse();
$mouse1->warna = 'Merah';
$mouse1->jumlah_tombol = 3;
$mouse1->jumlah_baterai = 2;

$mouse1->detail();

$mouse2 = new Mouse();
$mouse2->warna = 'Biru';
$mouse2->jumlah_tombol = 3;
$mouse2->jumlah_baterai = 1;

$mouse2->detail();

var_dump($mouse1);
echo "<br>";
var_dump($mouse2);
?>