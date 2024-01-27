<?php

declare(strict_types=1);

namespace App\Domain\Models\Interfaces;

use App\Domain\Entities\Interfaces\EventInterface;
use App\Domain\Models\Country;
use App\Domain\Models\Faction;

interface MilitaryEventInterface extends EventInterface
{
    /** @param Country[] $source
     *  @param Country[] $target
     */
    public function declareWar(array $source, array $target): void;
    public function annex(Country $source, Country $target): void;
    public function occupy(Country $source, Country $target): void;
    public function resistance(Faction $faction): void;
}
