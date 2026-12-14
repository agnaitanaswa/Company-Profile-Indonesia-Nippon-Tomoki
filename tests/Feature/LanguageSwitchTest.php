<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class LanguageSwitchTest extends TestCase
{
    public function test_language_choice_is_saved_and_used_across_pages(): void
    {
        $this->from('/')->post(route('change.language'), ['locale' => 'ja'])
            ->assertRedirect('/');

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('私たちと一緒に未来を描きましょう')
            ->assertDontSee('Rencanakan masa depanmu bersama');

        $this->get(route('layanan'))
            ->assertOk()
            ->assertSee('参加までの流れ')
            ->assertSee('N5からN3までのクラス');

        $this->get(route('tentang-kami'))
            ->assertOk()
            ->assertSee('ビジョン')
            ->assertDontSee('Visi Kami');

        $this->get(route('galeri'))
            ->assertOk()
            ->assertSee('施設・活動紹介')
            ->assertSee('快適な教室');

        $this->get(route('kontak'))
            ->assertOk()
            ->assertSee('お問い合わせ先')
            ->assertSee('プログラムについて質問があります...');
    }

    public function test_language_switch_rejects_an_external_referer(): void
    {
        $this->withHeader('referer', 'https://example.com/')
            ->post(route('change.language'), ['locale' => 'ja'])
            ->assertRedirect(route('beranda'));

        $this->withHeader('referer', 'javascript://localhost/alert(1)')
            ->post(route('change.language'), ['locale' => 'ja'])
            ->assertRedirect(route('beranda'));
    }

    public function test_translation_dictionaries_cover_every_literal_localization_call(): void
    {
        $indonesian = json_decode(file_get_contents(base_path('lang/id.json')), true, flags: JSON_THROW_ON_ERROR);
        $japanese = json_decode(file_get_contents(base_path('lang/ja.json')), true, flags: JSON_THROW_ON_ERROR);

        $this->assertEqualsCanonicalizing(array_keys($indonesian), array_keys($japanese));

        $files = array_map(
            fn ($file) => $file->getPathname(),
            File::allFiles(resource_path('views')),
        );
        $files[] = app_path('Http/Controllers/Controllers.php');

        foreach ($files as $file) {
            preg_match_all("/__\\('([^']+)'/", file_get_contents($file), $matches);

            foreach ($matches[1] as $key) {
                $this->assertArrayHasKey($key, $indonesian, "Missing Indonesian translation for: {$key}");
                $this->assertArrayHasKey($key, $japanese, "Missing Japanese translation for: {$key}");
            }
        }
    }

    public function test_consultation_redirect_uses_the_selected_language(): void
    {
        $response = $this->withSession(['locale' => 'ja'])->get(route('konsultasi-gratis'));
        $response->assertRedirect();

        parse_str(parse_url($response->headers->get('Location'), PHP_URL_QUERY), $query);

        $this->assertStringContainsString('無料相談を希望します', $query['text'] ?? '');
    }
}
