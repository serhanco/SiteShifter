<?php

namespace SiteShifter\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SiteShifter\Support\SiteAddress;

class SiteAddressTest extends TestCase
{
    /** @dataProvider cases */
    public function testEffectiveAddress(string $stored, string $host, bool $secure, string $expected): void
    {
        $this->assertSame($expected, SiteAddress::effective($stored, $host, $secure));
    }

    public function cases(): array
    {
        return [
            'staging keeps the live address' => ['http://live.com', 'staging-98.hostingersite.com', true, 'https://staging-98.hostingersite.com'],
            'subfolder kept' => ['https://live.com/blog/', 'copy.example.org', true, 'https://copy.example.org/blog'],
            'same host' => ['https://live.com', 'live.com', true, 'https://live.com'],
            'www difference is the same site' => ['https://www.live.com', 'live.com', true, 'https://www.live.com'],
            'no request (cli)' => ['https://live.com', '', false, 'https://live.com'],
            'ip address ignored' => ['https://live.com', '10.0.0.5', false, 'https://live.com'],
            'localhost ignored' => ['https://live.com', 'localhost:8080', false, 'https://live.com'],
            'internal proxy name ignored' => ['https://live.com', 'wp.internal', false, 'https://live.com'],
            'plain http keeps scheme' => ['http://live.com', 'other.com', false, 'http://other.com'],
            'port kept' => ['http://live.com', 'other.com:8443', true, 'https://other.com:8443'],
        ];
    }

    public function testSameSite(): void
    {
        $this->assertTrue(SiteAddress::same('https://www.a.com/', 'http://a.com'));
        $this->assertFalse(SiteAddress::same('https://a.com', 'https://b.com'));
        $this->assertFalse(SiteAddress::same('https://a.com/x', 'https://a.com'));
        $this->assertFalse(SiteAddress::same('', ''));
    }
}
