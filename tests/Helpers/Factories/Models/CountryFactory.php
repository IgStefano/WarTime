<?php

declare(strict_types=1);

namespace App\Tests\Helpers\Factories\Models;

use App\Domain\Entities\Country;

class CountryFactory extends Country
{

    public function __construct()
    {
        $this->politicalLeader = null;
        $this->militaryLeaders = [];
        $this->relations = [];
        $this->id = 1;
        $this->name = 'Country test name';
        $this->description = 'Country test description';
    }

    public function returnThis()
    {
        return $this;
    }
};
