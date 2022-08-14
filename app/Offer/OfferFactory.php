<?php

namespace App\Offer;

use App\DeliveryService\DeliveryCost;

class OfferFactory
{
    /**
     * @param string $code
     * @param DeliveryCost $delivery_cost
     * @return OfferInterface
     * @throws \Exception
     */
    public function initialize(string $code, DeliveryCost $delivery_cost): OfferInterface
    {
        switch (strtolower($code)) {
            case 'ofr001':
                return new OFR001($delivery_cost);
            case 'ofr002':
                return new OFR002($delivery_cost);
            case 'ofr003':
                return new OFR003($delivery_cost);
            default:
                throw new \Exception("Offer code not existed!");
        }
    }

}
