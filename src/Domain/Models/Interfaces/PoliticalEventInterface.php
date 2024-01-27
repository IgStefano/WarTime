<?php

declare(strict_types=1);

namespace App\Domain\Models\Interfaces;

use App\Domain\Entities\Interfaces\EventInterface;
use App\Domain\Entities\Leader;
use App\Domain\Models\Country;
use App\Domain\Models\Faction;

interface PoliticalEventInterface extends EventInterface
{
    public function internalAffairs(Country $country, string $affairType, Leader $politicalLeader, string $politicalOffice): void;
    public function externalAffairs(Country $source, Country $target, string $affairType): void;
    public function resistance(Faction $faction): void;
}
