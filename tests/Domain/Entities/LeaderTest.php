<?php

declare(strict_types=1);

use App\Domain\Entities\Leader;
use App\Tests\Domain\Entities\Helpers\Factories\Entities\LeaderFactory;
use PHPUnit\Framework\TestCase;

final class LeaderTest extends TestCase
{
    protected LeaderFactory $mockLeader;

    protected function setUp(): void
    {
        $this->mockLeader = new LeaderFactory();
    }

    public function testLeaderCreation(): void
    {
        $this->assertInstanceOf(Leader::class, $this->mockLeader->returnThis());
    }

    public function testDateOfBirth(): void
    {
        $this->mockLeader->setDateOfBirth(DateTime::createFromFormat('Y-m-d', '1874-11-30'));
        $this->assertEquals('1874-11-30', $this->mockLeader->getDateOfBirth()->format('Y-m-d'));
    }

    public function testDateOfDeath(): void
    {
        $this->mockLeader->setDateOfDeath(DateTime::createFromFormat('Y-m-d', '1965-01-24'));
        $this->assertEquals('1965-01-24', $this->mockLeader->getDateOfDeath()->format('Y-m-d'));
    }
}
