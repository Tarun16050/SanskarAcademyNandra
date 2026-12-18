<?php

namespace Tests\Feature;

use Livewire\Livewire;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_renders_all_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeLivewire('pages::home')
            ->assertSee('Rooted in values.')
            ->assertSee('Everything a child needs to grow')
            ->assertSee('Simple, transparent admission in 4 steps')
            ->assertSee('Notices &amp; upcoming events', false)
            ->assertSee('Life at Sanskar Vaily');
    }

    public function test_language_toggle_switches_and_rejects_unknown_values(): void
    {
        Livewire::test('pages::home')
            ->assertSet('lang', 'en')
            ->call('setLang', 'hi')
            ->assertSet('lang', 'hi')
            ->call('setLang', 'fr')
            ->assertSet('lang', 'en');
    }
}
