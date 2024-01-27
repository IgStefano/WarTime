<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Entities\Belligerent;
use App\Services\Validation;
use Exception;

class RelationGraph
{
    private array $graph = [];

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

    public function alterRelation(Belligerent $source, string $status, Belligerent $target, array $metadata = [])
    {
        $this->validateStatus($status);

        if (!isset($this->graph[$source->getId()])) {
            $this->graph[$source->getId()] = [];
        }

        if (!isset($this->graph[$target->getId()])) {
            $this->graph[$target->getId()] = [];
        }

        if ($target->getId() === $source->getId()) {
            throw new Exception("Belligerant cannot set relation with itself.");
        }

        $sourceEdge = [
            'status' => $status,
            'belligerent' => $target,
            'metadata' => $metadata
        ];

        $targetEdge = [
            'status' => $status,
            'belligerent' => $source,
            'metadata' => $metadata
        ];

        $this->graph[$source->getId()][] = $sourceEdge;
        $this->graph[$target->getId()][] = $targetEdge;
    }

    public function getRelations(Belligerent $belligerent): array
    {
        return isset($this->graph[$belligerent->getId()]) ? $this->graph[$belligerent->getId()] : [];
    }

    public function findRelation(Belligerent $source, Belligerent $target): string | null
    {
        if (isset($this->graph[$source->getId()])) {
            foreach ($this->graph[$source->getId()] as $edge) {
                if ($edge['belligerent']->getId() === $target->getId()) {
                    return $edge['status'];
                }
            }
        }

        return null;
    }

    public function getRelationGraph(): array
    {
        return $this->graph;
    }
}
