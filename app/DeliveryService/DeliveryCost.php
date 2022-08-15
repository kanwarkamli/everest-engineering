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

    /**
     * @param float $weight
     * @return $this
     */
    public function setWeight(float $weight): DeliveryCost
    {
        $this->weight = $weight;
        return $this;
    }

    /**
     * @return float
     */
    public function getWeight(): float
    {
        return $this->weight;
    }

    /**
     * @param int $number_of_package
     * @return $this
     */
    public function setNumberOfPackage(int $number_of_package): DeliveryCost
    {
        $this->number_of_package = $number_of_package;
        return $this;
    }

    /**
     * @return int
     */
    public function getNumberOfPackage(): int
    {
        return $this->number_of_package;
    }

    /**
     * @param float $distance
     * @return $this
     */
    public function setDistance(float $distance): DeliveryCost
    {
        $this->distance = $distance;
        return $this;
    }

    /**
     * @return float
     */
    public function getDistance(): float
    {
        return $this->distance;
    }

    /**
     * @param float $amount
     * @return $this
     */
    public function setDiscountAmount(float $amount): DeliveryCost
    {
        $this->discount_amount = $amount;
        return $this;
    }

    /**
     * @return float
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
