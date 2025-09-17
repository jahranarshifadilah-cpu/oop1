<?php
class hewan
{

    public $warna = "hitam", $umur;
    public function makan()
    {
        return "hewan sedang makan";
    }

}

class kucing extends hewan
{
    public function suara()
    {
        return "meong meong";
    }
}
$kucing = new kucing();
echo $kucing->warna; //hitam
echo "<br>";
