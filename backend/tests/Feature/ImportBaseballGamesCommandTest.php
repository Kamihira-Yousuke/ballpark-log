<?php

namespace Tests\Feature;

use App\Models\Game;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Console\Command;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportBaseballGamesCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_imports_game_schedules(): void
    {
        config()->set('baseball-api.driver', 'fake');
        $this->seed(DatabaseSeeder::class);

        $this->artisan('baseball:import-games', [
            '--from' => '2026-03-01',
            '--to' => '2026-03-31',
        ])
            ->expectsOutput('Baseball game schedule import finished.')
            ->expectsOutput('Created: 2')
            ->expectsOutput('Updated: 0')
            ->expectsOutput('Skipped: 2')
            ->expectsOutput('Errors: 0')
            ->assertExitCode(Command::SUCCESS);

        $this->assertSame(2, Game::query()->count());
    }

    public function test_command_rejects_invalid_date_range(): void
    {
        $this->artisan('baseball:import-games', [
            '--from' => '2026-04-01',
            '--to' => '2026-03-01',
        ])
            ->expectsOutput('The --from option must be before or equal to --to.')
            ->assertExitCode(Command::FAILURE);
    }
}
