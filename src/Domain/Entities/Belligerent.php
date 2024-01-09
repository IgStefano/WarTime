<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Interfaces\BelligerentInterface;
use App\Domain\Entities\Leader;
use App\Domain\Entities\Services\Relation;
use App\Domain\Entities\Traits\HasDescription;
use App\Domain\Entities\Traits\HasId;
use App\Domain\Entities\Traits\HasName;
use Exception;

abstract class Belligerent implements BelligerentInterface
{
    use HasId;
    use HasName;
    use HasDescription;

    protected Leader | null $politicalLeader;
    /** @var Leader[] */
    protected array $militaryLeaders;

    /** @var Relation[] */
    protected array $relations;

    public function getPoliticalLeader(): Leader
    {
        if (!$this->politicalLeader) {
            throw new Exception("A political leader needs to be set before this function is called");
        }
        return $this->politicalLeader;
    }

    protected function setPoliticalLeader(Leader $politicalLeader): void
    {
        $this->politicalLeader = $politicalLeader;
    }

    /** @return Leader[] */
    public function getMilitaryLeaders(): array
    {
        return $this->militaryLeaders;
    }

    public function addMilitaryLeader(Leader $militaryLeader, string $rank): void
    {
        if ($this->militaryLeaders[$militaryLeader->getId()]) {
            throw new Exception("Selected military leader was already added.");
        }

        if (!$rank) {
            throw new Exception("Rank cannot be empty.");
        }

        $this->militaryLeaders[$militaryLeader->getId()] = [$rank => $militaryLeader];
        $militaryLeader->setRank($rank);
    }

    public function removeMilitaryLeader(Leader $militaryLeader): void
    {
        unset($this->militaryLeaders[$militaryLeader->getId()]);
    }

    public function changeMilitaryLeaderRank(Leader $militaryLeader, string $rank): void
    {
        if (!$militaryLeader->isMilitaryLeader()) {
            throw new Exception("Selected leader is not a military leader.");
        }

        if (!$this->militaryLeaders[$militaryLeader->getId()]) {
            throw new Exception("Selected military leader was not previously added.");
        }

        if (!$rank) {
            throw new Exception("Rank cannot be empty.");
        }

        $this->militaryLeaders[$militaryLeader->getId()] = [$rank => $militaryLeader];
        $militaryLeader->setRank($rank);
    }

    /** @return Relation[] */
    public function getRelations(): array
    {
        return $this->relations;
    }

    public function findRelation(Belligerent $belligerent): array | null
    {
        $relation = null;

        foreach ($this->relations as $relation) {
            if ($relation->getRelation()[0] === $belligerent->getName()) {
                return $relation->getRelation();
            }
        }

        return $relation;
    }

    public function addRelation(string $status, Belligerent $belligerent): void
    {
        array_push($this->relations, new Relation($status, $belligerent));
    }

    public function __construct(array $militaryLeaders, array $relations, int $id, string $name, string $description, ?Leader $politicalLeader = null)
    {
        $this->setId($id);
        $this->setName($name);
        $this->setDescription($description);
        $this->militaryLeaders = $militaryLeaders;
        $this->relations = $relations;
        $politicalLeader && $this->politicalLeader = $politicalLeader;
    }
}
