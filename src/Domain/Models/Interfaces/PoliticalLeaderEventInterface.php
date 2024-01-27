<?php

declare(strict_types=1);

namespace App\Domain\Models\Interfaces;

use App\Domain\Entities\Leader;

interface PoliticalLeaderEventInterface extends LeaderEventInterface
{
    public function alterPoliticalOffice(Leader $leader): void;
}
