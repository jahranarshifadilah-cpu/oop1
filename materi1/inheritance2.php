<?php
class kendaraan 
{
    public $merk, $warna;
    
    public function __construct($merk,$warna)
    {
        $this->merk = $merk;
        $this->warna = $warna;
    }

    public function jalan()
    {
        return "kendaraan berjalan";
    }
}
 class mobil extends kendaraan
 {
    public $jumlah_pintu;
    public function __construct($merk, $warna, $jumlah_pintu)
    {
        parent::__construct($merk,$warna);
        $this->jumlah_pintu = $jumlah_pintu;
    }

 public function info()
    {
    return "merk: " . $this->merk . "<br>" . 
    "warna: " . $this->warna . "<br>" . 
    "jumlah pintu: " . $this->jumlah_pintu . "<br>"; 
 }
}
$mobil = new mobil("toyota", "merah",4);
echo $mobil->info();
echo $mobil->jalan(); // kendaraan sedang berjalan
?>