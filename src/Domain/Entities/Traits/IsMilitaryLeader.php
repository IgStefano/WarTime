<?php

declare(strict_types=1);

namespace App\Domain\Entities\Traits;

trait IsMilitaryLeader
{
    protected string $rank;

    public function setRank(string $rank): void
    {
        $this->rank = $rank;
    }

    public function getRank(): string
    {
        return $this->rank;
    }

    public function isMilitaryLeader(): bool
    {
        return !!$this->getRank();
    }

    protected function __construct(string $rank)
    {
        $this->rank = $rank;
    }
}
