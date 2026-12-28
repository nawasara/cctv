<?php

namespace Nawasara\Cctv\Tests;

use Nawasara\Cctv\Models\Camera;
use PHPUnit\Framework\TestCase;

/**
 * Batas channel kamera.
 *
 * Sampai Desember 2026 form menolak channel di atas 16, sementara NVR
 * pengganti melaporkan 64 channel: 16 kamera baru tidak dapat dicatat.
 */
class ChannelLimitTest extends TestCase
{
    public function test_channel_nvr_64_dapat_dicatat(): void
    {
        $this->assertGreaterThanOrEqual(64, Camera::MAX_CHANNEL);
    }

    /** Kolom `channel` unsignedTinyInteger: di atas 255 akan gagal di database. */
    public function test_tidak_melampaui_kolom(): void
    {
        $this->assertLessThanOrEqual(255, Camera::MAX_CHANNEL);
    }
}
