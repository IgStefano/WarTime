<?php

declare(strict_types=1);

namespace App\Tests\Helpers\Factories\Entities;

use App\Domain\Entities\Belligerent;

class BelligerentFactory extends Belligerent
{
    public function __construct()
    {
        parent::__construct(militaryLeaders: [], relations: [], id: 1, name: 'Belligerent test name', description: 'Belligerent test description', politicalLeader: null);
    }

    public function returnThis()
    {
        return $this;
    }
};
