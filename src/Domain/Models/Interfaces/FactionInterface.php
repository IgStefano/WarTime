<?php

declare(strict_types=1);

namespace App\Domain\Models\Interfaces;

use App\Domain\Entities\Interfaces\BelligerentInterface;

interface FactionInterface extends BelligerentInterface
{
    public function nonViolentResistance(): void;
    public function uprising(): void;
    public function guerrillaWarfare(): void;
}
