<?php

declare(strict_types=1);

namespace App\Domain\Models\Interfaces;

use App\Domain\Entities\Interfaces\EventInterface;
use App\Domain\Entities\Leader;

interface LeaderEventInterface extends EventInterface
{
    public function inactivate(Leader $leader): void;
    public function activate(Leader $leader): void;
}
