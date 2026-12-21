<?php

namespace Tests\Unit;

use App\Services\KalkulatorService;
use PHPUnit\Framework\TestCase;

class KalkulatorServiceTest extends TestCase
{
    public function test_tambah_mengembalikan_hasil_penjumlahan(): void
    {
        $service = new KalkulatorService();

        $this->assertEquals(5, $service->tambah(2, 3));
        $this->assertEquals(0, $service->tambah(-1, 1));
    }

    public function test_bagi_dengan_nol_mengembalikan_null(): void
    {
        $service = new KalkulatorService();

        $this->assertEquals(5, $service->bagi(10, 2));
        $this->assertNull($service->bagi(10, 0));
    }

        public function test_kurang_mengembalikan_hasil_pengurangan(): void
    {
        $service = new KalkulatorService();

        $this->assertEquals(2, $service->kurang(5, 3));
        $this->assertEquals(-5, $service->kurang(0, 5));
    }

    public function test_kali_mengembalikan_hasil_perkalian(): void
    {
        $service = new KalkulatorService();

        $this->assertEquals(6, $service->kali(2, 3));
        $this->assertEquals(0, $service->kali(0, 5));
    }
}
