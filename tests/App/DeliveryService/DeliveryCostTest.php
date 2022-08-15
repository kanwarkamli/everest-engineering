<?php

namespace Tests\App\DeliveryService;

use App\DeliveryService\DeliveryCost;
use App\Offer\OfferFactory;
use PHPUnit\Framework\TestCase;

class DeliveryCostTest extends TestCase
{
    public function test_set_base_cost()
    {
        $delivery_cost = new DeliveryCost();
        $delivery_cost->setBaseCost(100);

        $this->assertSame(100.00, $delivery_cost->getBaseCost());
    }

    public function test_discount_eligibility()
    {
        $offer_factory = new OfferFactory();
        $delivery_cost = new DeliveryCost();
        $delivery_cost->setBaseCost(100);
        $delivery_cost->setWeight(5);
        $delivery_cost->setDistance(5);

        $offer = $offer_factory->initialize('OFR001', $delivery_cost);
        $this->assertFalse($offer->isEligible());

        $offer_factory = new OfferFactory();
        $delivery_cost = new DeliveryCost();
        $delivery_cost->setBaseCost(100);
        $delivery_cost->setWeight(10);
        $delivery_cost->setDistance(100);

        $offer = $offer_factory->initialize('OFR003', $delivery_cost);
        $this->assertTrue($offer->isEligible());
    }

    public function test_discount_amount_is_zero_if_criteria_not_met()
    {
        $offer_factory = new OfferFactory();
        $delivery_cost = new DeliveryCost();
        $delivery_cost->setBaseCost(100);
        $delivery_cost->setWeight(5);
        $delivery_cost->setDistance(5);

        $offer = $offer_factory->initialize('OFR001', $delivery_cost);
        $delivery_cost->calculate($offer);

        $this->assertSame(0.0, $delivery_cost->getDiscountAmount());
    }

    public function test_discount_amount_is_not_zero_if_criteria_are_met()
    {
        $offer_factory = new OfferFactory();
        $delivery_cost = new DeliveryCost();
        $delivery_cost->setBaseCost(100);
        $delivery_cost->setWeight(10);
        $delivery_cost->setDistance(100);

        $offer = $offer_factory->initialize('OFR003', $delivery_cost);
        $delivery_cost->calculate($offer);

        $this->assertSame(35.0, $delivery_cost->getDiscountAmount());
    }

    public function test_delivery_cost_without_promo()
    {
        $delivery_cost = new DeliveryCost();
        $delivery_cost->setBaseCost(100);
        $delivery_cost->setWeight(10);
        $delivery_cost->setDistance(100);

        $this->assertSame(700.0, $delivery_cost->calculate());
    }

    public function test_delivery_cost_with_promo()
    {
        $offer_factory = new OfferFactory();
        $delivery_cost = new DeliveryCost();
        $delivery_cost->setBaseCost(100);
        $delivery_cost->setWeight(10);
        $delivery_cost->setDistance(100);

        $offer = $offer_factory->initialize('OFR003', $delivery_cost);

        $this->assertSame(665.0, $delivery_cost->calculate($offer));
    }

    public function test_delivery_cost_with_invalid_promo()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Offer code not existed!');

        $offer_factory = new OfferFactory();
        $delivery_cost = new DeliveryCost();
        $delivery_cost->setBaseCost(100);
        $delivery_cost->setWeight(10);
        $delivery_cost->setDistance(100);

        $offer_factory->initialize('NOTEXISTEDPROMO', $delivery_cost);
    }
}
