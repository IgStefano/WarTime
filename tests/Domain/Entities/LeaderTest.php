<?php

declare(strict_types=1);

use App\Domain\Entities\Leader;
use App\Tests\Domain\Entities\Helpers\Factories\Entities\LeaderFactory;
use PHPUnit\Framework\TestCase;

final class LeaderTest extends TestCase
{
    protected $mockLeader;

    protected function setUp(): void
    {
        $this->mockLeader = new LeaderFactory();
    }

    public function testLeaderCreation(): void
    {
        $this->assertInstanceOf(Leader::class, $this->mockLeader->returnThis());
    }
}
