<?php

require_once('./jasa.php');
require_once('./VirtualAccount.php');
require_once('./Qris.php');

use PBO\Marketplace\Jasa;
use PBO\Marketplace\VirtualAccount;
use PBO\Marketplace\Qris;


$produk = new Jasa();

$produk->setKode('P0001')->setNama('Laptop')->setHarga(10000000)->setStok(5);

echo "Produk: ". $produk->getNama();
echo "<br/>";

echo "Harga: Rp.". $produk->getHarga();
echo "<br/>";

echo "Stok: ". $produk->getStok();
echo "<br/>";

echo "Pajak:". $produk->pajak() . "%";
echo "<br/>";

echo "Total harga setelah pajak: Rp.". $produk->total();
echo "<br/>";

echo "Metode Pembayaran: ". $produk->payment(new Qris()); echo "<br>";