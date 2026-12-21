<?php

namespace Tests\Feature;

use Tests\TestCase;

class KalkulatorFeatureTest extends TestCase
{
    public function test_halaman_kalkulator_dapat_diakses(): void
    {
        $response = $this->get('/kalkulator');

        $response->assertStatus(200);
        $response->assertSee('Kalkulator DevOps');
    }

    public function test_hitung_post_mengembalikan_hasil_yang_benar(): void
    {
        $response = $this->post('/kalkulator', [
            'a' => 12,
            'b' => 4,
            'operasi' => 'kurang',
        ]);

        $response->assertSee('Hasil:');
        $response->assertSee('8');
    }
}