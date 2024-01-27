<?php

declare(strict_types=1);

namespace App\Domain\Models\Interfaces;

use App\Domain\Entities\Interfaces\EventInterface;
use App\Domain\Models\Country;
use App\Domain\Models\Faction;

interface PoliticalEventInterface extends EventInterface
{
    public function internalAffairs(Country $country, string $affairType): void;
    public function externalAffairs(Country $source, Country $target, string $affairType): void; // start and end alliance or non-aggression pact, surrendering
    public function resistance(Faction $faction): void;
}
