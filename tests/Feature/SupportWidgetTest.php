<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_show_whatsapp_and_chat_buttons(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('https://wa.me/254742813733', false)
            ->assertSee('Open AI support chat');
    }

    public function test_chat_without_api_key_hands_off_to_whatsapp(): void
    {
        config(['services.anthropic.key' => null]);

        $this->postJson('/chat', ['messages' => [['role' => 'user', 'content' => 'Hi']]])
            ->assertOk()
            ->assertJson(['handoff' => true])
            ->assertJsonStructure(['reply']);
    }

    public function test_chat_validates_messages(): void
    {
        $this->postJson('/chat', ['messages' => [['role' => 'system', 'content' => 'x']]])
            ->assertStatus(422);

        $this->postJson('/chat', ['messages' => [['role' => 'user', 'content' => str_repeat('a', 1001)]]])
            ->assertStatus(422);
    }
}
