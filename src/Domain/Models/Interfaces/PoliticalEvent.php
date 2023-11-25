<?php

declare(strict_types=1);

namespace App\Domain\Models\Interfaces;

use App\Domain\Entities\Belligerent;
use App\Domain\Entities\Country;
use App\Domain\Entities\Interfaces\EventInterface;

interface PoliticalEventInterface extends EventInterface
{
    public function internalAffairs(Country $country, string $type): void;
    public function startAlliance(Belligerent $source, Belligerent $target): void;
    public function startNonAggressionPact(Belligerent $source, Belligerent $target): void;
    public function surrender(Country $country): void;
    public function resistance(Belligerent $faction): void;
}
