<?php

declare(strict_types=1);

namespace App\Domain\Entities\Traits;

trait HasDescription
{
    protected string $description;

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    protected function __construct(string $description)
    {
        $this->description = $description;
    }
}
