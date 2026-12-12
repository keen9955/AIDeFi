<?php
/**
 * Tests for AIDeFi
 */

use PHPUnit\Framework\TestCase;
use Aidefi\Aidefi;

class AidefiTest extends TestCase {
    private Aidefi $instance;

    protected function setUp(): void {
        $this->instance = new Aidefi(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Aidefi::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
