<?php

declare(strict_types=1);

namespace App\Domain\Models\Interfaces;

use App\Domain\Entities\Belligerent;
use App\Domain\Entities\Interfaces\EventInterface;
use App\Domain\Entities\Leader;

interface PoliticalEventInterface extends EventInterface
{
    public function internalAffairs(Belligerent $country, string $type): void;
    public function startAlliance(Belligerent $source, Belligerent $target): void;
    public function startNonAggressionPact(Belligerent $source, Belligerent $target): void;
    public function changePoliticalLeader(Leader $leader): void;
    public function surrender(Belligerent $country): void;
    public function resistance(Belligerent $faction): void;
}
