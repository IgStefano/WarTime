<?php

declare(strict_types=1);

use App\Domain\Entities\Belligerent;

class Relation

{
    private string $status;
    private Belligerent $belligerent;

    private function validateStatus(string $status)
    {
        return match ($status) {
            'neutral' => true,
            'at_war' => true,
            'alliance' => true,
            'non_aggression' => true,
            default => throw new Error("Invalid status used. Relation status must be either 'neutral', 'at_war', 'alliance' or 'non-aggression', " . $status . "received.")
        };
    }

    public function __construct(string $status, Belligerent $belligerent)
    {
        $this->belligerent = $belligerent;
        $this->validateStatus($status) && $this->status = $status;
    }

    public function setRelation(string $status)
    {
        $this->validateStatus($status) && $this->status = $status;
    }
}
