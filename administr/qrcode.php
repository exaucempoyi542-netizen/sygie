<?php

$qr="FK.png";
require 'phpqrcode.php';
QRcode::png("Bonjour", $qr);

?>