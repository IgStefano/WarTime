<?php

declare(strict_types=1);

use App\Domain\Entities\Country;
use App\Tests\Helpers\Factories\Entities\LeaderFactory;
use App\Tests\Helpers\Factories\Models\CountryFactory;
use PHPUnit\Framework\TestCase;

final class CountryTest extends TestCase
{
    protected CountryFactory $mockCountry;

    protected function setUp(): void
    {
        $this->mockCountry = new CountryFactory();
    }

    public function testCountryCreation(): void
    {
        $this->assertInstanceOf(Country::class, $this->mockCountry->returnThis());
    }

    public function testCountryHoldElections(): void
    {
        $oldLeader = $this->mockCountry->getPoliticalLeader();
        $newLeader = new LeaderFactory();
        $this->mockCountry->holdElections($newLeader, 'President');
        $this->assertNotEquals($oldLeader->getName(), $this->mockCountry->getPoliticalLeader()->getName());
        $this->assertEquals("Leader test name", $this->mockCountry->getPoliticalLeader()->getName());
    }

    public function testCountryCoup(): void
    {
        $oldLeader = $this->mockCountry->getPoliticalLeader();
        $newLeader = new LeaderFactory();
        $this->mockCountry->coup($newLeader, 'Despot');
        $this->assertNotEquals($oldLeader->getName(), $this->mockCountry->getPoliticalLeader()->getName());
        $this->assertEquals("Leader test name", $this->mockCountry->getPoliticalLeader()->getName());
    }
}
