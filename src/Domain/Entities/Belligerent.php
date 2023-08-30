<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Leader;
use HasId;
use HasName;
use HasDescription;

abstract class Belligerent
{
    use HasId;
    use HasName;
    use HasDescription;

    private Leader $politicalLeader;
    /** @var Leader[] */
    private array $militaryLeaders;

    /** @var Relation[] */
    private array $relations;

    public function getPoliticalLeader(): Leader
    {
        return $this->politicalLeader;
    }

    public function setPoliticalLeader(Leader $politicalLeader): void
    {
        $this->politicalLeader = $politicalLeader;
    }

    /** @return Leader[] */
    public function getMilitaryLeaders(): array
    {
        return $this->militaryLeaders;
    }

    public function addMilitaryLeader(Leader $militaryLeader): void
    {
        $this->militaryLeaders[$militaryLeader->getId()] = $militaryLeader;
    }

    public function removeMilitaryLeader(Leader $militaryLeader): void
    {
        unset($this->militaryLeaders[$militaryLeader->getId()]);
    }

    /** @return Relation[] */
    public function getRelations(): array
    {
        return $this->relations;
    }

    protected function __construct(Leader $politicalLeader, array $militaryLeaders, array $relations, int $id, string $name, string $description)
    {
        $this->setId($id);
        $this->setName($name);
        $this->setDescription($description);
        $this->politicalLeader = $politicalLeader;
        $this->militaryLeaders = $militaryLeaders;
        $this->relations = $relations;
    }
}
