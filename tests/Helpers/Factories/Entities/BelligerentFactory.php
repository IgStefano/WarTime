<?php

declare(strict_types=1);

namespace App\Tests\Helpers\Factories\Entities;

use App\Domain\Entities\Belligerent;
use App\Services\RelationGraph;

class BelligerentFactory extends Belligerent
{
    public function __construct(int $id = 1, RelationGraph $relationGraph = new RelationGraph())
    {
        parent::__construct(militaryLeaders: [], relationGraph: $relationGraph, id: $id, name: 'Belligerent test name', description: 'Belligerent test description', politicalLeader: null);
    }
};
