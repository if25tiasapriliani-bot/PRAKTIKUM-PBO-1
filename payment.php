<?php

namespace pbo\Marketplace;

interface PaymentInterface {

    public function pay ();
}

class Payment implements PaymentInterface {

    public function pay (){
        return "metode pembayaran";
    }
}