<?php

require 'vendor/autoload.php';

use wataridori\BiasRandom\BiasRandom;

$biasRandom = new BiasRandom();

$biasRandom->addElement('Tran', 20);
$biasRandom->addElement('Duc', 30);
$biasRandom->addElement('Thang', 40);

// Random ra 1 phần tử trong số 4 phần tử là 'wataridori', 'Tran', 'Duc', và 'Thang'
// Tỉ lệ ra 'wataridori' sẽ là 10%
// Tỉ lệ ra 'Tran' sẽ là 20%
// Tỉ lệ ra 'Duc' sẽ là 30%
// Tỉ lệ ra 'Thang' sẽ là 40%

echo json_encode($biasRandom->random(1));