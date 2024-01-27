<?php

declare(strict_types=1);

namespace App\Domain\Models;

use App\Domain\Entities\Belligerent;
use App\Domain\Entities\Leader;
use App\Services\RelationGraph;
use App\Domain\Enums\PoliticalSystem;
use App\Domain\Enums\CountryStatus;
use App\Domain\Models\Interfaces\CountryInterface;
use Exception;

class Country extends Belligerent implements CountryInterface
{
    private string $politicalSystem;
    private string $status;
    /** @var int[] */
    private array $controlledCountries = [];

    public function getPoliticalSystem(): string
    {
        return $this->politicalSystem;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function addControlledCountry(int $countryId): void
    {
        if (!isset($this->controlledCountries[$countryId])) {
            $this->controlledCountries[] = $countryId;
        }
    }

    public function removeControlledCountry(int $countryId): void
    {
        if (isset($this->controlledCountries[$countryId])) {
            unset($this->controlledCountries[$countryId]);
        }
    }

    public function setStatus(string $status): void
    {
        if ((new CountryStatus())->validateCountryStatus($status)) {
            $this->status = $status;
        }
    }

    public function holdElections(Leader $politicalLeader, string $politicalOffice): void
    {
        if (!$politicalOffice) {
            throw new Exception("Political office cannot be empty when holding elections.");
        }

        if ($this->politicalSystem !== PoliticalSystem::Democratic) {
            throw new Exception("Elections cannot be held by non-democratic countries.");
        }

        if ($politicalLeader->getStatus() !== 'active') {
            throw new Exception("Political office cannot be occupied by an inactive Leader.");
        }

        if ($this->getStatus() === 'inactive') {
            throw new Exception("Inactive countries cannot hold elections.");
        }

        $this->setPoliticalLeader($politicalLeader);
        $politicalLeader->setPoliticalOffice($politicalOffice);
    }

    public function coup(Leader $politicalLeader, string $politicalOffice): void
    {
        if (!$politicalOffice) {
            throw new Exception("Political office cannot be empty after a coup d'état.");
        }

        if ($politicalLeader->getStatus() !== 'active') {
            throw new Exception("Political office cannot be occupied by an inactive Leader.");
        }

        if ($this->getStatus() === 'inactive') {
            throw new Exception("Inactive countries cannot have a coup d'état.");
        }

        $this->setPoliticalLeader($politicalLeader);
        $politicalLeader->setPoliticalOffice($politicalOffice);
    }

    public function __construct(string $politicalSystem, string $status, array $militaryLeaders, RelationGraph $relationGraph, int $id, string $name, string $description, ?Leader $politicalLeader = null)
    {
        parent::__construct($militaryLeaders, $relationGraph, $id, $name, $description, $politicalLeader = null);

        if ((new PoliticalSystem())->validatePoliticalSystem($politicalSystem)) {
            $this->politicalSystem = $politicalSystem;
        }

        if ((new CountryStatus())->validateCountryStatus($status)) {
            $this->status = $status;
        }
    }
}
