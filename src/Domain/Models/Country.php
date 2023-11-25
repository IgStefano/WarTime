<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Models\Interfaces\CountryInterface;
use Exception;

class Country extends Belligerent implements CountryInterface
{
    public function holdElections(Leader $politicalLeader, string $politicalOffice): void
    {
        if (!$politicalOffice) {
            throw new Exception("Political office cannot be empty when holding elections.");
        }

        $this->setPoliticalLeader($politicalLeader);
        $politicalLeader->setPoliticalOffice($politicalOffice);
    }
}
