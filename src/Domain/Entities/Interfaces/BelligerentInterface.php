<?php

declare(strict_types=1);

namespace App\Domain\Entities\Interfaces;

use App\Domain\Entities\Leader;

interface BelligerentInterface extends TemplateInterface
{
    public function getPoliticalLeader(): Leader;
    public function setPoliticalLeader(Leader $politicalLeader): void;

    /** @return Leader[] */
    public function getMilitaryLeaders(): array;
    public function addMilitaryLeader(Leader $militaryLeader): void;
    public function removeMilitaryLeader(Leader $militaryLeader): void;

    /** @return Relation[] */
    public function getRelations(): array;
}
