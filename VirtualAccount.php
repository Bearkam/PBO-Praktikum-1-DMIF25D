<?php
    namespace PBO\Marketplace;

    require_once('./Payment.php');

    use PBO\Marketplace\Payment;

    class VirtualAccount extends Payment {
        
    public function pay() {
        return "bayar via va";
    }
    }
