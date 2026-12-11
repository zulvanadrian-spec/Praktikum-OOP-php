<?php

namespace Pbo\Marketplace;

interface PaymentInterface{
    public function pay();
}

class Payment implements PaymentInterface {
    public function pay() {
        echo "Metode Pembayaran";
    }
}