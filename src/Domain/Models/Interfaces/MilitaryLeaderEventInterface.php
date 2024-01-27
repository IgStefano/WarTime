<?php

declare(strict_types=1);

namespace App\Domain\Models\Interfaces;

use App\Domain\Entities\Leader;

interface MilitaryLeaderEventInterface extends LeaderEventInterface
{
    public function alterMilitaryRank(Leader $militaryLeader): void;
}
