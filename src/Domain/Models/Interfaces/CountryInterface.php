<?php

declare(strict_types=1);

namespace App\Domain\Models\Interfaces;

use App\Domain\Entities\Interfaces\BelligerentInterface;
use App\Domain\Entities\Leader;

interface CountryInterface extends BelligerentInterface
{
    public function getPoliticalSystem(): string;
    public function getStatus(): string;
    public function addControlledCountry(int $countryId): void;
    public function removeControlledCountry(int $countryId): void;
    public function holdElections(Leader $politicalLeader, string $politicalOffice): void;
    public function coup(Leader $politicalLeader, string $politicalOffice): void;
}
