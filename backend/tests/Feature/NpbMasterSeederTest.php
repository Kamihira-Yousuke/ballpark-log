<?php

namespace Tests\Feature;

use App\Enums\League;
use App\Enums\StadiumType;
use App\Models\Stadium;
use App\Models\Team;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NpbMasterSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_npb_teams_and_major_stadiums(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(12, Team::query()->count());
        $this->assertSame(6, Team::query()->where('league', League::Central->value)->count());
        $this->assertSame(6, Team::query()->where('league', League::Pacific->value)->count());
        $this->assertSame(12, Stadium::query()->count());

        $this->assertDatabaseHas('teams', [
            'name' => '読売ジャイアンツ',
            'short_name' => '巨人',
            'league' => League::Central->value,
        ]);

        $this->assertDatabaseHas('teams', [
            'name' => '福岡ソフトバンクホークス',
            'short_name' => 'ソフトバンク',
            'league' => League::Pacific->value,
        ]);

        $this->assertDatabaseHas('stadiums', [
            'name' => '東京ドーム',
            'prefecture' => '東京都',
            'city' => '文京区',
            'stadium_type' => StadiumType::Indoor->value,
        ]);

        $this->assertDatabaseHas('stadiums', [
            'name' => '阪神甲子園球場',
            'prefecture' => '兵庫県',
            'city' => '西宮市',
            'stadium_type' => StadiumType::Outdoor->value,
        ]);
    }

    public function test_seeded_stadiums_have_coordinates(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(0, Stadium::query()->whereNull('latitude')->count());
        $this->assertSame(0, Stadium::query()->whereNull('longitude')->count());
    }

    public function test_database_seeder_can_run_multiple_times_without_duplicates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(12, Team::query()->count());
        $this->assertSame(12, Stadium::query()->count());
    }

    public function test_seeded_master_data_uses_enum_casts(): void
    {
        $this->seed(DatabaseSeeder::class);

        $team = Team::query()->where('name', '読売ジャイアンツ')->firstOrFail();
        $stadium = Stadium::query()->where('name', '東京ドーム')->firstOrFail();

        $this->assertSame(League::Central, $team->league);
        $this->assertSame(StadiumType::Indoor, $stadium->stadium_type);
    }
}
