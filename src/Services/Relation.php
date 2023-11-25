<?php

declare(strict_types=1);

namespace App\Domain\Entities\Services;

use App\Domain\Entities\Belligerent;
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
            default => throw new Exception("Invalid status used. Relation status must be either 'none', 'at_war', 'alliance' or 'non-aggression', " . $status . "received.")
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
