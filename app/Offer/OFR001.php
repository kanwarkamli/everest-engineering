<?php

namespace App\Offer;

class OFR001 extends Offer implements OfferInterface
{
    /**
     * OFFR001
     * 10% Discount
     *
     * Distance <= 200 km
     * Weight between 70-200 kg
     *
     * @return bool
     */
    public function isEligible(): bool
    {
        return ($this->delivery_cost->getWeight() >= 70 && $this->delivery_cost->getWeight() <= 200)
            && $this->delivery_cost->getDistance() <= 200;
    }

    /**
     * 10% Discount
     *
     * @return float
     */
    public function getDiscountRate(): float
    {
        return $this->isEligible()
            ? 0.1
            : 0;
    }
}
