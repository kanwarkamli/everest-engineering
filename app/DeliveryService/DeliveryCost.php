<?php

namespace App\DeliveryService;

use App\Offer\OfferInterface;

class DeliveryCost
{
    private float $base_cost;
    private int $number_of_package;
    private float $distance;
    private float $weight = 0;

    public function __construct()
    {
        //
    }

    public function setBaseCost(float $base_cost): DeliveryCost
    {
        $this->base_cost = $base_cost;
        return $this;
    }

    public function getBaseCost(): float
    {
        return $this->base_cost;
    }

    public function setWeight(float $weight): DeliveryCost
    {
        $this->weight = $weight;
        return $this;
    }

    public function getWeight(): float
    {
        return $this->weight;
    }

    public function setNumberOfPackage(int $number_of_package): DeliveryCost
    {
        $this->number_of_package = $number_of_package;
        return $this;
    }

    public function getNumberOfPackage(): int
    {
        return $this->number_of_package;
    }

    public function setDistance(float $distance): DeliveryCost
    {
        $this->distance = $distance;
        return $this;
    }

    public function getDistance(): float
    {
        return $this->distance;
    }

    /**
     * @param OfferInterface $offer
     * @return float|int
     */
    public function getDiscountAmount(OfferInterface $offer): float|int
    {
        $total_cost = $this->base_cost + ($this->weight * 10) + ($this->distance * 5);
        return $offer->getDiscountRate() * $total_cost;
    }

    /**
     * Calculate the delivery cost
     * Base delivery cost + (Package total weight * 10) + (Distance to destination * 5)
     *
     * @param OfferInterface|null $offer
     * @return float
     */
    public function calculate(OfferInterface $offer = null): float
    {
        $total_cost = $this->base_cost + ($this->weight * 10) + ($this->distance * 5);

        if (!is_null($offer)
            && $offer->isEligible()
        ) {
            return $total_cost - ($offer->getDiscountRate() * $total_cost);
        }

        return $total_cost;
    }
}
