<?php

declare(strict_types=1);

namespace App\Domain\Models\Interfaces;

use App\Domain\Entities\Belligerent;
use App\Domain\Entities\Interfaces\EventInterface;

interface MilitaryEventInterface extends EventInterface
{
    /** @param Belligerent[] $source
     *  @param Belligerent[] $target
     */
    public function declareWar(array $source, array $target): void;
    public function bombing(Belligerent $source, Belligerent $target): void;
    public function annex(Belligerent $source, Belligerent $target): void;
    public function occupy(Belligerent $source, Belligerent $target): void;
    public function resistance(Belligerent $faction): void;
}
