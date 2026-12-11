<?php

namespace Tests\Feature;

use Tests\TestCase;

class SmokeTest extends TestCase
{
    public function test_public_pages_load(): void
    {
        foreach (['/', '/lineup', '/lineup/apex', '/configurator', '/test-drive', '/store', '/store/classic-cap', '/cart'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_unknown_model_is_404(): void
    {
        $this->get('/lineup/nope')->assertNotFound();
    }
}
