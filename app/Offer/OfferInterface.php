<?php

namespace App\Offer;

interface OfferInterface
{
    public function isEligible();
    public function getDiscountRate();
}
