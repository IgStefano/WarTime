<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entities\Helpers\Factories\Entities;

use App\Domain\Entities\Leader;

class LeaderFactory extends Leader
{
    public function __construct()
    {
        $this->belligerent = new BelligerentFactory();
        $this->id = 1;
        $this->name = 'Leader test name';
        $this->description = 'Leader test description';
        $this->dateOfBirth = null;
        $this->dateOfDeath = null;
    }

    public function returnThis()
    {
        return $this;
    }
};
