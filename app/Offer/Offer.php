<?php

namespace App\Offer;

use App\DeliveryService\DeliveryCost;

class Offer
{
    protected DeliveryCost $delivery_cost;

    public function __construct(DeliveryCost $delivery_cost)
    {
        $this->delivery_cost = $delivery_cost;
    }
}
