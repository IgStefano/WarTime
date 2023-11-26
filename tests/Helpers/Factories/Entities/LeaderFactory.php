<?php

declare(strict_types=1);

namespace App\Tests\Helpers\Factories\Entities;

use App\Domain\Entities\Leader;

class LeaderFactory extends Leader
{
    public function __construct()
    {
        parent::__construct(belligerentId: (new BelligerentFactory())->getId(), id: 1, name: 'Leader test name', description: 'Leader test description', dateOfBirth: null, dateOfDeath: null, status: 'active');
    }

    public function returnThis()
    {
        return $this;
    }
};
