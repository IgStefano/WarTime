<?php

declare(strict_types=1);

namespace App\Domain\Models;

use App\Domain\Entities\Belligerent;
use App\Domain\Entities\Event;
use App\Domain\Enums\MilitaryEvents;
use App\Domain\Models\Interfaces\MilitaryEventInterface;
use DateTimeInterface;
use Exception;

class MilitaryEvent extends Event implements MilitaryEventInterface
{
    private string $type = '';

    public function __construct(string $type, DateTimeInterface $startDate, Belligerent $belligerent, int $id, string $name, string $description, DateTimeInterface $endDate = null)
    {
        parent::__construct($startDate, $belligerent->getId(), $id, $name, $description, $endDate = null);

        if ((new MilitaryEvents())->validateMilitaryEvents($type)) {
            $this->type = $type;
        }
    }

    /** 
     * @param Country[] $source 
     * @param Country[] $target
     */
    public function declareWar(array $source, array $target): void
    {
        foreach ($source as $source) {
            foreach ($target as $target) {
                if ($source->getId() === $target->getId()) {
                    throw new Exception("Country " . $source->getName() . " cannot declare war against self.");
                }
                $source->relationGraph->alterRelation(source: $source, status: 'at_war', target: $target);
            }
        }
    }
    public function annex(Country $source, Country $target): void
    {
        $target->setStatus('inactive');
        $source->addControlledCountry($target->getId());
    }
    public function occupy(Country $source, Country $target): void
    {
        $target->setStatus('occupied');
        $source->addControlledCountry($target->getId());
    }
    public function resistance(Faction $faction): void
    {
    }
    public function battle()
    {
    }
}
