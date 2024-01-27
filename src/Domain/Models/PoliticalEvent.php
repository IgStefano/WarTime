<?php

declare(strict_types=1);

namespace App\Domain\Models;

use App\Domain\Entities\Belligerent;
use App\Domain\Entities\Event;
use App\Domain\Entities\Leader;
use App\Domain\Enums\PoliticalEvents;
use App\Domain\Models\Interfaces\PoliticalEventInterface;
use App\Services\Validation;
use DateTimeInterface;
use Exception;

class PoliticalEvent extends Event implements PoliticalEventInterface
{
    private string $type = '';

    public function __construct(string $type, DateTimeInterface $startDate, Belligerent $belligerent, int $id, string $name, string $description, DateTimeInterface $endDate = null)
    {
        parent::__construct($startDate, $belligerent->getId(), $id, $name, $description, $endDate = null);

        if ((new PoliticalEvents())->validatePoliticalEvents($type)) {
            $this->type = $type;
        }
    }

    public function internalAffairs(Country $country, string $affairType, Leader $politicalLeader, string $politicalOffice): void
    {
        (new Validation())->EventsValidation(PoliticalEvents::InternalAffairs->name, $this->type, 'internal affairs', 'Political Event');

        match ($affairType) {
            'hold_election' => $country->holdElections($politicalLeader, $politicalOffice),
            'coup' => $country->coup($politicalLeader, $politicalOffice),
            default => throw new Exception("{$affairType} is an invalid internal affair type.")
        };
    }

    public function externalAffairs(Belligerent $source, Belligerent $target, string $affairType): void
    {
        (new Validation())->EventsValidation(PoliticalEvents::ExternalAffairs->name, $this->type, 'external affairs', 'Political Event');

        match ($affairType) {
            'alliance' => $source->relationGraph->alterRelation($source, 'alliance', $target),
            'non_aggression_pact' => $source->relationGraph->alterRelation($source, 'non_aggression', $target),
            default => throw new Exception("{$affairType} is an invalid external affair type.")
        };
    }

    public function resistance(Faction $faction): void
    {
        (new Validation())->EventsValidation(PoliticalEvents::Resistance->name, $this->type, 'resistance', 'Political Event');
    }
}
