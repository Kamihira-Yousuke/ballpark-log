<?php

namespace Database\Seeders;

use App\Enums\League;
use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Seed NPB 12 teams.
     */
    public function run(): void
    {
        $teams = [
            ['name' => '読売ジャイアンツ', 'short_name' => '巨人', 'league' => League::Central],
            ['name' => '阪神タイガース', 'short_name' => '阪神', 'league' => League::Central],
            ['name' => '横浜DeNAベイスターズ', 'short_name' => 'DeNA', 'league' => League::Central],
            ['name' => '広島東洋カープ', 'short_name' => '広島', 'league' => League::Central],
            ['name' => '東京ヤクルトスワローズ', 'short_name' => 'ヤクルト', 'league' => League::Central],
            ['name' => '中日ドラゴンズ', 'short_name' => '中日', 'league' => League::Central],
            ['name' => '福岡ソフトバンクホークス', 'short_name' => 'ソフトバンク', 'league' => League::Pacific],
            ['name' => '北海道日本ハムファイターズ', 'short_name' => '日本ハム', 'league' => League::Pacific],
            ['name' => '千葉ロッテマリーンズ', 'short_name' => 'ロッテ', 'league' => League::Pacific],
            ['name' => '東北楽天ゴールデンイーグルス', 'short_name' => '楽天', 'league' => League::Pacific],
            ['name' => 'オリックス・バファローズ', 'short_name' => 'オリックス', 'league' => League::Pacific],
            ['name' => '埼玉西武ライオンズ', 'short_name' => '西武', 'league' => League::Pacific],
        ];

        foreach ($teams as $team) {
            Team::query()->updateOrCreate(
                ['name' => $team['name']],
                [
                    'external_id' => null,
                    'short_name' => $team['short_name'],
                    'league' => $team['league'],
                    'logo_url' => null,
                ],
            );
        }
    }
}
