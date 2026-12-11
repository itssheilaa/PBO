<?php

require_once('./Jasa.php');
require_once('./VirtualAccount.php');
require_once('./Qris.php');

use PBO\Marketplace\Jasa;
use PBO\Marketplace\VirtualAccount;
use PBO\Marketplace\Qris;

//object
$product = new Jasa();
$product->setKode('P0001')
        ->setNama('Laptop')
        ->setHarga(10000000)
        ->setStok(5);

//hasil
echo "Product: ". $product->getNama();
echo "<br>";
echo "Harga: ". $product->getHarga();
echo "<br>";
echo "Stok: ". $product->getStok();
echo "<br>";
echo "Pajak: ". $product->PAJAK()."%";
echo "<br>";
echo "<br>";
echo "Total setelah pajak: Rp.". $product->total();

echo "</br>";
echo "Metode Pembayaran: ".$product->payment(new VirtualAccount()); 
echo "</br>";
echo "Metode Pembayaran: ".$product->payment(new Qris());