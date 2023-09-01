<?php

declare(strict_types=1);

use App\Domain\Entities\Belligerent;
use App\Tests\Domain\Entities\Helpers\Factories\Entities\BelligerentFactory;
use PHPUnit\Framework\TestCase;

final class BelligerentTest extends TestCase
{
    protected $mockBelligerent;

    protected function setUp(): void
    {
        $this->mockBelligerent = new BelligerentFactory();
    }

    public function testBelligerentCreation(): void
    {
        $this->assertInstanceOf(Belligerent::class, $this->mockBelligerent->returnThis());
    }
}
