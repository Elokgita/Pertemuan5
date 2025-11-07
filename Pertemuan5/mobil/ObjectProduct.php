<?php
require_once "Product.php";
//buat objek
$produk = new Product("Laptop", 20000000);
echo $produk->getNama();
echo "<br>";
echo $produk->getHarga();
