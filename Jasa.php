<?php

namespace pbo\marketplace;

require_once('./PropertyConstant.php');
require_once('./Payment.php');

use pbo\Marketplace\Produk;

class Jasa {

    use produk;

    public function payment(Payment $payment) {

        return $payment->pay();
    }

        
}