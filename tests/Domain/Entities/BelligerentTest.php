<?php

declare(strict_types=1);

use App\Domain\Entities\Belligerent;
use App\Tests\Helpers\Factories\Entities\BelligerentFactory;
use App\Tests\Helpers\Factories\Entities\LeaderFactory;
use PHPUnit\Framework\TestCase;

final class BelligerentTest extends TestCase
{
    protected BelligerentFactory $mockBelligerent;

    protected function setUp(): void
    {
        $this->mockBelligerent = new BelligerentFactory();
    }

    public function testBelligerentCreation(): void
    {
        $this->assertInstanceOf(Belligerent::class, $this->mockBelligerent);
    }

    public function testGetMilitaryLeaders(): void
    {
        $this->assertIsArray($this->mockBelligerent->getMilitaryLeaders());
    }

    public function testManageMilitaryLeaders(): void
    {
        $militaryLeader = new LeaderFactory();

        $this->assertEquals([], $this->mockBelligerent->getMilitaryLeaders());

        $this->mockBelligerent->addMilitaryLeader($militaryLeader, 'General');
        $this->assertNotEquals([], $this->mockBelligerent->getMilitaryLeaders());
        $this->assertEquals([$militaryLeader->getId() => ['General' => $militaryLeader]], $this->mockBelligerent->getMilitaryLeaders());

        $this->mockBelligerent->removeMilitaryLeader($militaryLeader);
        $this->assertEquals([], $this->mockBelligerent->getMilitaryLeaders());
    }
}
