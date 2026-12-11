<?php

namespace PBO\Marketplace;
require_once('./PropertyConstant.php');
require_once('./Payment.php');

use PBO\Marketplace\Product;
use PBO\Marketplace\Payment;

class Jasa{
    use Product;
    public function payment(Payment $payment) {
        return $payment->pay();
    }
}