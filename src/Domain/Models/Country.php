<?php

declare(strict_types=1);

namespace App\Domain\Models;

use App\Domain\Entities\Belligerent;
use App\Domain\Entities\Leader;
use App\Domain\Models\Enums\PoliticalSystem;
use App\Domain\Models\Interfaces\CountryInterface;
use Exception;

class Country extends Belligerent implements CountryInterface
{
    private string $politicalSystem;

    public function getPoliticalSystem(): string
    {
        return $this->politicalSystem;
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

        $this->setPoliticalLeader($politicalLeader);
        $politicalLeader->setPoliticalOffice($politicalOffice);
    }

    public function __construct(string $politicalSystem, array $militaryLeaders, array $relations, int $id, string $name, string $description, ?Leader $politicalLeader = null)
    {
        parent::__construct($militaryLeaders, $relations, $id, $name, $description, $politicalLeader = null);

        if ((new PoliticalSystem())->validatePoliticalSystem($politicalSystem)) {
            $this->politicalSystem = $politicalSystem;
        }
    }
}
