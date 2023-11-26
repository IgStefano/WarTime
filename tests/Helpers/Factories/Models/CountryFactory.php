<?php

declare(strict_types=1);

namespace App\Tests\Helpers\Factories\Models;

use App\Domain\Models\Country;

class CountryFactory extends Country
{

    public function __construct()
    {
        parent::__construct(politicalSystem: 'democratic', politicalLeader: null, militaryLeaders: [], relations: [], id: 1, name: 'Country test name', description: 'Country test description');
    }

    public function returnThis()
    {
        return $this;
    }
};
