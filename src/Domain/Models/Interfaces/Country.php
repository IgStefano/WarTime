<?php

declare(strict_types=1);

namespace App\Domain\Models\Interfaces;

use App\Domain\Entities\Interfaces\BelligerentInterface;
use App\Domain\Entities\Leader;

interface CountryInterface extends BelligerentInterface
{
    public function holdElections(Leader $politicalLeader, string $politicalOffice): void;
    public function coup(Leader $politicalLeader, string $politicalOffice): void;
}
