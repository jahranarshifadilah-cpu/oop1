<!DOCTYPE html>
<html>
<head>
    <title>Formulir Kasir Indomaret</title>
</head>
<body>
    <table>
    <h2 align="center">Kasir Indomaret</h2>
    <tr><td>
    <form method="post" action="">
        <label>Nama Barang :</label>
        <input type="text" name="nama_barang" required>
          </td></tr>
          <tr><td>
        <label>Harga Satuan :</label>
        <input type="number" name="harga" required>
        </td></tr>
        <tr></tr>
        <label>Jumlah        :</label>
        <input type="number" name="jumlah" required>
         </td></tr>
         <tr><td>
        <label>Diskon (%)     :</label>
        <input type="number" name="diskon" min="0" max="100" required>
           </td></tr>
           <tr><td>
        <input type="submit" name="submit" value="Hitung Total">
         </td></tr>

    </form>
     </table>
    <hr>

    <?php
    class Transaksi {
        public $nama_barang;
        public $harga;
        public $jumlah;

        public function __construct($nama_barang, $harga, $jumlah) {
            $this->nama_barang = $nama_barang;
            $this->harga = $harga;
            $this->jumlah = $jumlah;
        }

        public function NamaBarang() {
            return $this->nama_barang;
        }

        public function HargaSatuan() {
            return $this->harga;
        }

        public function Jumlah() {
            return $this->jumlah;
        }
    }

    class BarangNormal extends Transaksi {
        public function hitungTotal() {
            return $this->harga * $this->jumlah;
        }

        public function Diskon() {
            return 0;
        }
    }

    class BarangDiskon extends Transaksi {
      public $diskon;

        public function __construct($nama_barang, $harga, $jumlah, $diskon) {
            parent::__construct($nama_barang, $harga, $jumlah);
            $this->diskon = $diskon;
        }

        public function hitungTotal() {
            $subtotal = $this->harga * $this->jumlah;
            $potongan = $subtotal * ($this->diskon / 100);
            return $subtotal - $potongan;
        }

        public function Diskon() {
            return $this->diskon;
        }
    }

    if (isset($_POST['submit'])) {
        $nama = $_POST['nama_barang'];
        $harga = $_POST['harga'];
        $jumlah = $_POST['jumlah'];
        $diskon = $_POST['diskon'];

        if ($diskon > 0) {
            $barang = new BarangDiskon($nama, $harga, $jumlah, $diskon);
        } else {
            $barang = new BarangNormal($nama, $harga, $jumlah);
        }

        echo "<h3>Hasil Transaksi:</h3>";
        echo "Nama Barang: " . $barang->NamaBarang() . "<br>";
        echo "Harga Satuan: Rp " . number_format($barang->HargaSatuan(), 0, ',', '.') . "<br>";
        echo "Jumlah: " . $barang->Jumlah() . "<br>";
        echo "Diskon: " . $barang->Diskon() . " %<br>";
        echo "Total Harga: Rp " . number_format($barang->hitungTotal(), 0, ',', '.') . "<br>";
    }
    ?>
</body>
</html>


