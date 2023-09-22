<?php

declare(strict_types=1);

use App\Domain\Entities\Event;
use App\Tests\Domain\Entities\Helpers\Factories\Entities\EventFactory;
use PHPUnit\Framework\TestCase;

final class EventTest extends TestCase
{
    protected EventFactory $mockEvent;

    protected function setUp(): void
    {
        $this->mockEvent = new EventFactory();
    }

    public function testEventCreation(): void
    {
        $this->assertInstanceOf(Event::class, $this->mockEvent->returnThis());
    }

    public function testGetEventDates(): void
    {
        $this->assertIsArray($this->mockEvent->getEventDates());
    }
}
