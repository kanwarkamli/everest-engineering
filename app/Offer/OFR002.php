<?php

namespace App\Offer;

class OFR002 extends Offer implements OfferInterface
{
    /**
     * OFFR002
     * 7% Discount
     *
     * Distance between 50-150 km
     * Weight between 100-250 kg
     *
     * @return bool
     */
    public function isEligible(): bool
    {
        return ($this->delivery_cost->getWeight() >= 100 && $this->delivery_cost->getWeight() <= 250)
            && ($this->delivery_cost->getDistance() >= 50 && $this->delivery_cost->getDistance() <= 150);
    }

    /**
     * 7% Discount
     *
     * @return float
     */
    public function getDiscountRate(): float
    {
        return $this->isEligible()
            ? 0.07
            : 0;
    }
}
