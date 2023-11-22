<?php

declare(strict_types=1);

namespace App\Domain\Models\Interfaces;

use App\Domain\Entities\Belligerent;

interface BattleInterface extends MilitaryEventInterface
{
    /** @param Belligerent[] $source
     *  @param Belligerent[] $target
     */
    public function invasion(array $source, array $target): void;
    /** @param Belligerent[] $source
     *  @param Belligerent[] $target
     */
    public function siege(array $source, array $target): void;
}
