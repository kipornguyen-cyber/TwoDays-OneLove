<?php

namespace Tests\Feature;

use Tests\TestCase;

class InvitationPageTest extends TestCase
{
    public function test_invitation_page_loads(): void
    {
        $this->get(route('invitation'))
            ->assertOk()
            ->assertSee(config('invitation.title'), false);
    }

    public function test_invitation_renders_core_sections(): void
    {
        $response = $this->get(route('invitation'));

        $response->assertOk();

        foreach (['data-countdown', 'id="cover"', 'id="dresscode"', 'id="rundown"', 'id="journey"', 'id="share"', 'countdown__unit'] as $needle) {
            $response->assertSee($needle, false);
        }

        foreach (config('invitation.dresscode.colors') as $color) {
            $response->assertSee($color['hex'], false);
        }
    }

    public function test_invitation_renders_every_journey_photo(): void
    {
        $response = $this->get(route('invitation'));

        foreach (config('invitation.journey.items') as $item) {
            $response->assertSee(asset($item['photo']), false)
                ->assertSee($item['title'], false);
        }
    }

    public function test_invitation_renders_the_full_rundown(): void
    {
        $response = $this->get(route('invitation'));

        $response->assertOk()->assertSee('class="rundown"', false);

        foreach (config('invitation.rundown.items') as $item) {
            $response->assertSee($item['time'], false)
                ->assertSee($item['title'], false);
        }
    }

    public function test_guest_name_comes_from_query_string(): void
    {
        $this->get(route('invitation', ['to' => 'Budi']))
            ->assertOk()
            ->assertSee('Budi', false);

        $this->get(route('invitation'))
            ->assertOk()
            ->assertDontSee('Kepada <strong>', false);
    }

    public function test_dresscode_renders_every_outfit_illustration(): void
    {
        $response = $this->get(route('invitation'));

        $response->assertOk()->assertSee('class="outfits"', false);

        foreach (config('invitation.dresscode.outfits') as $outfit) {
            $this->assertFileExists(public_path($outfit['img']));

            $response->assertSee(asset($outfit['img']), false)
                ->assertSee($outfit['title'], false);
        }
    }

    public function test_every_journey_photo_asset_exists(): void
    {
        foreach (config('invitation.journey.items') as $item) {
            $this->assertFileExists(public_path($item['photo']));
        }
    }

    public function test_location_section_embeds_a_map(): void
    {
        $response = $this->get(route('invitation'));

        $response->assertOk()
            ->assertSee('id="lokasi"', false)
            ->assertSee('maps.google.com', false)
            ->assertSee('<iframe', false);
    }

    public function test_map_section_is_skipped_when_disabled(): void
    {
        config()->set('invitation.map.enabled', false);

        $response = $this->get(route('invitation'));

        $response->assertOk()->assertDontSee('id="lokasi"', false);
    }

    public function test_music_player_shows_when_audio_exists(): void
    {
        $this->assertFileExists(public_path(config('invitation.music.src')));

        $this->get(route('invitation'))
            ->assertOk()
            ->assertSee('id="bgm"', false)
            ->assertSee('id="musicBtn"', false)
            ->assertSee(asset(config('invitation.music.src')), false);
    }

    public function test_music_player_is_hidden_when_disabled(): void
    {
        config()->set('invitation.music.enabled', false);

        $this->get(route('invitation'))
            ->assertOk()
            ->assertDontSee('id="bgm"', false)
            ->assertDontSee('id="musicBtn"', false);
    }
}
