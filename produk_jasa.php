<?php

//panggil file PropertyConstant
require_once('./Jasa.php');
require_once('./VirtualAccount.php');
require_once('./Qris.php');

use pbo\Marketplace\Jasa;
use pbo\Marketplace\VirtualAccount;
use pbo\Marketplace\Qris;


//object
$produk = new Jasa();

$produk->setKode('P0001')->setNama('Laptop')->setHarga(10000000)->setStok(5);

//hasil 
echo "Produk: ". $produk->getNama();
echo "<br/>";

echo "Harga: Rp. ". $produk->getHarga();
echo "<br/>";

echo "Stok: ". $produk->getStok();
echo "<br/>";

echo "Pajak: ". $produk->pajak() . "%";
echo "<br/>";

echo "Total Harga Setelah Pajak: ". $produk->total() ;
echo "<br/>";

echo "Metode Pembayaran: ". $produk->payment(new VirtualAccount());
echo "<br/>";

echo "Metode Pembayaran: ". $produk->payment(new Qris());