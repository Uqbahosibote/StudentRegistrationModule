<?php

use PHPUnit\Framework\TestCase;

final class SampleTest extends TestCase
{
    public function testAdditionWorks(): void
    {
        $this->assertSame(4, 2 + 2);
    }
}