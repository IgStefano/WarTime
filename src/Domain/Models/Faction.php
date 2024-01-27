<?php

declare(strict_types=1);

namespace App\Domain\Models;

use App\Domain\Entities\Belligerent;
use App\Domain\Entities\Leader;
use App\Services\RelationGraph;
use App\Domain\Enums\FactionStatus;
use App\Domain\Models\Interfaces\FactionInterface;

class Faction extends Belligerent implements FactionInterface
{
    private string $status;

    public function activateFaction(): void
    {
        if ($this->status === 'inactive') {
            $this->status = 'active';
        }
    }

    public function deactivateFaction(): void
    {
        if ($this->status === 'active') {
            $this->status = 'inactive';
        }
    }

    public function __construct(string $status, array $militaryLeaders, RelationGraph $relationGraph, int $id, string $name, string $description, ?Leader $politicalLeader = null)
    {
        parent::__construct($militaryLeaders, $relationGraph, $id, $name, $description, $politicalLeader = null);
        if ((new FactionStatus())->validateFactionStatus($status)) {
            $this->status = $status;
        }
    }
}
