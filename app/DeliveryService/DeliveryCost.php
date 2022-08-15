<?php

namespace App\DeliveryService;

use App\Offer\OfferInterface;

class DeliveryCost
{
    private float $base_cost;
    private int $number_of_package;
    private float $distance;
    private float $weight = 0;
    private int|float $discount_amount;

    public function __construct()
    {
        //
    }

    /**
     * @param float $base_cost
     * @return $this
     */
    public function setBaseCost(float $base_cost): DeliveryCost
    {
        $this->base_cost = $base_cost;
        return $this;
    }

    /**
     * @return float
     */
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

    public function setDiscountAmount(float $amount): DeliveryCost
    {
        $this->discount_amount = $amount;
        return $this;
    }

    /**
     * @return float|int
     */
    public function getDiscountAmount(): float
    {
        return $this->discount_amount;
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
            $this->setDiscountAmount($offer->getDiscountRate() * $total_cost);
            return $total_cost - $this->getDiscountAmount();
        }

        $this->setDiscountAmount(0);
        return $total_cost;
    }
}
