<?php
    namespace PBO\Marketplace;

    require_once('./Payment.php');

    use PBO\Marketplace\Payment;

    class Qris extends Payment {
        
    public function pay() {
        return "bayar via QRIS";
    }
    }
