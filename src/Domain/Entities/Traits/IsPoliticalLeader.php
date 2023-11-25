<?php

declare(strict_types=1);

namespace App\Domain\Entities\Traits;

trait IsPoliticalLeader
{
    protected string $politicalOffice;

    public function setPoliticalOffice(string $politicalOffice): void
    {
        $this->politicalOffice = $politicalOffice;
    }

    public function getPoliticalOffice(): string
    {
        return $this->politicalOffice;
    }

    public function isPoliticalLeader(): bool
    {
        return !!$this->getPoliticalOffice();
    }

    protected function __construct(string $politicalOffice)
    {
        $this->politicalOffice = $politicalOffice;
    }
}
