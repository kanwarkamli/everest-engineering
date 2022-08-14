<?php

namespace App\Offer;

class OFR003 extends Offer implements OfferInterface
{
    /**
     * OFFR003
     * 5% Discount
     *
     * Distance between 50-250 km
     * Weight between 10-150 kg
     *
     * @return bool
     */
    public function isEligible(): bool
    {
        return ($this->delivery_cost->getWeight() >= 10 && $this->delivery_cost->getWeight() <= 150)
            && ($this->delivery_cost->getDistance() >= 50 && $this->delivery_cost->getDistance() <= 250);
    }

    /**
     * 5% Discount
     *
     * @return float
     */
    public function getDiscountRate(): float
    {
        return $this->isEligible()
            ? 0.05
            : 0;
    }
}
