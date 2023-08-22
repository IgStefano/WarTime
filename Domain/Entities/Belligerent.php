<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Leader;
use Error;

abstract class Belligerent
{
    private string $name;
    private string $description;

    private Leader $politicalLeader;
    /** @var Leader[] */
    private array $militaryLeaders;

    /** @var Relation[] */
    private array $relations;

    protected function __construct(string $name, string $description, Leader $politicalLeader, array $militaryLeaders, array $relations)
    {
        $this->name = $name;
        $this->description = $description;
        $this->politicalLeader = $politicalLeader;
        $this->militaryLeaders = $militaryLeaders;
        $this->relations = $relations;
    }
}

class Relation
{
    private string $status;
    private Belligerent $belligerent;

    private function validateStatus(string $status)
    {
        return match ($status) {
            'neutral' => true,
            'at_war' => true,
            'alliance' => true,
            'non_aggression' => true,
            default => throw new Error("Invalid status used. Relation status must be either 'neutral', 'at_war', 'alliance' or 'non-aggression, " . $status . "received.")
        };
    }

    public function __construct(string $status, Belligerent $belligerent)
    {
        $this->belligerent = $belligerent;
        $this->validateStatus($status) && $this->status = $status;
    }

    public function setRelation(string $status)
    {
        $this->validateStatus($status) && $this->status = $status;
    }
}
