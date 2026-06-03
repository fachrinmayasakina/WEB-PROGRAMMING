<?php
class Mahasiswa{
    var $nama;
    var $tempat_lahir;
    var $tanggal_lahir;

    function __construct($nama, $tempat_lahir, $tanggal_lahir)
    {
        $this->nama = $nama;
        $this->tempat_lahir = $tempat_lahir;
        $this->tanggal_lahir = $tanggal_lahir;
        $this->detail();
    }

    function detail()
    {
        echo 'nama : '.$this->nama."<br>";
        echo 'tempat_lahir : '.$this->tempat_lahir."<br>";
        echo 'tanggal_lahir : '.$this->tanggal_lahir."<br>";
    }
}

class MahasiswaSI extends Mahasiswa{
    var $prodi = "Sistem Informasi";
}

class MahasiswaTI extends Mahasiswa{
    var $prodi = "Teknik Informatika";
}

$dessy = new MahasiswaSI('Dessy Anggela', 'Dharmasraya', '18 Desember 2004');
echo "Prodi : ".$dessy->prodi."<br><br>";

$rio = new MahasiswaTI('Rio Abdur', 'Dharmasraya', '26 Mei 2004');
echo "Prodi : ".$rio->prodi."<br>";
?>