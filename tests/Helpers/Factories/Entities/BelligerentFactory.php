<?php

declare(strict_types=1);

namespace App\Tests\Helpers\Factories\Entities;

use App\Domain\Entities\Belligerent;
use App\Services\RelationGraph;

class BelligerentFactory extends Belligerent
{
    public function __construct()
    {
        parent::__construct(militaryLeaders: [], relationGraph: new RelationGraph(), id: 1, name: 'Belligerent test name', description: 'Belligerent test description', politicalLeader: null);
    }
};
