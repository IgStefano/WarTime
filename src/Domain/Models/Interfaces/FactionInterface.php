<?php

declare(strict_types=1);

namespace App\Domain\Models\Interfaces;

use App\Domain\Entities\Interfaces\BelligerentInterface;

interface FactionInterface extends BelligerentInterface
{
    public function activateFaction(): void;
    public function deactivateFaction(): void;
}
