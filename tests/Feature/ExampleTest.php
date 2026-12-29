<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_frontend_pages_return_successful_responses(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/creator-studio')->assertStatus(200);
        $this->get('/collection')->assertStatus(200);
    }
}
