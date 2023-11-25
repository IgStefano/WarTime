<?php

declare(strict_types=1);

namespace App\Domain\Entities\Interfaces;

use App\Domain\Entities\Leader;

interface BelligerentInterface extends TemplateInterface
{
    public function getPoliticalLeader(): Leader;

    /** @return Leader[] */
    public function getMilitaryLeaders(): array;
    public function addMilitaryLeader(Leader $militaryLeader, string $rank): void;
    public function removeMilitaryLeader(Leader $militaryLeader): void;
    public function changeMilitaryLeaderRank(Leader $militaryLeader, string $rank): void;

    /** @return Relation[] */
    public function getRelations(): array;
}
