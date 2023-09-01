<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entities\Helpers\Factories\Entities;

use App\Domain\Entities\Event;
use DateTime;

class EventFactory extends Event
{
    protected $mockBelligerent;
    protected $id = 1;
    protected $name = 'Event test name';
    protected $description = 'Event test description';
    protected $startDate;
    protected $endDate;

    public function __construct()
    {
        $this->mockBelligerent = new BelligerentFactory();
        $this->startDate = new DateTime('1939-09-01');
        $this->endDate = new DateTime('1945-09-02');
    }

    public function returnThis()
    {
        return $this;
    }
};
