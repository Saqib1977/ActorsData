<?php

namespace Tests\Feature;

//use App\Models\Actor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActorTest extends TestCase
{
    use RefreshDatabase;

    public function test_form_displays()
    {
        $this->get('/')->assertStatus(200)->assertSee('Submit Actor Information');
    }

    public function test_api_prompt_validation()
    {
        $this->getJson('/api/actors/prompt-validation')
            ->assertStatus(200)
            ->assertJson(['message' => 'Please enter your first name and last name, and also provide your address.']);
    }

    public function test_store_actor_validation()
    {
        $response = $this->post('/actors', [
            'email' => '',
            'description' => ''
        ]);
        $response->assertSessionHasErrors(['email', 'description']);
    }
}
