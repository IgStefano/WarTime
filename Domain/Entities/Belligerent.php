<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Leader;
use Error;
use Template;

abstract class Belligerent extends Template
{
    private Leader $politicalLeader;
    /** @var Leader[] */
    private array $militaryLeaders;

    /** @var Relation[] */
    private array $relations;

    public function getPoliticalLeader()
    {
        return $this->politicalLeader;
    }

    public function setPoliticalLeader(Leader $politicalLeader)
    {
        $this->politicalLeader = $politicalLeader;
    }

    public function getMilitaryLeaders()
    {
        return $this->militaryLeaders;
    }

    public function addMilitaryLeader(Leader $militaryLeader)
    {
        array_push($this->militaryLeaders, $militaryLeader);
    }

    public function removeMilitaryLeader(Leader $militaryLeader)
    {
        $id = $militaryLeader->getId();
        array_filter($this->militaryLeaders, function (Leader $leader) use ($id) {
            return $leader->getId() !== $id;
        });
    }

    public function getRelations()
    {
        return $this->relations;
    }

    protected function __construct(Leader $politicalLeader, array $militaryLeaders, array $relations)
    {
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
