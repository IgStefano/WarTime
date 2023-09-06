<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entities\Helpers\Factories\Entities;

use App\Domain\Entities\Belligerent;

class BelligerentFactory extends Belligerent
{
    public function __construct()
    {
        $this->politicalLeader = null;
        $this->militaryLeaders = [];
        $this->relations = [];
        $this->id = 1;
        $this->name = 'Belligerent test name';
        $this->description = 'Belligerent test description';
    }

    public function returnThis()
    {
        return $this;
    }
};
