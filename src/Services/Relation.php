<?php

declare(strict_types=1);

namespace App\Domain\Entities\Services;

use App\Domain\Entities\Belligerent;
use App\Domain\Services\Validation;
use Exception;

class Relation

{
    private string $status;
    private Belligerent $belligerent;

    private function validateStatus(string $status)
    {
        return match ($status) {
            'none' => true,
            'at_war' => true,
            'alliance' => true,
            'non_aggression' => true,
            default => Validation::getInstance()->validationError(type: 'relation status', expectedChoices: ['none', 'at_war', 'alliance', 'non_aggression'], receivedChoice: $status)
        };
    }

    public function __construct(string $status, Belligerent $belligerent)
    {
        $this->belligerent = $belligerent;
        $this->validateStatus($status) && $this->status = $status;
    }

    public function getRelation(): array
    {
        return array($this->belligerent->getName() => $this->status);
    }

    public function setRelation(string $status)
    {
        $this->validateStatus($status) && $this->status = $status;
    }
}
