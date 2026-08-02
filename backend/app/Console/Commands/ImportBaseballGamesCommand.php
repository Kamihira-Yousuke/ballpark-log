<?php

namespace App\Console\Commands;

use App\Services\GameSchedule\GameScheduleImportService;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Throwable;

class ImportBaseballGamesCommand extends Command
{
    protected $signature = 'baseball:import-games
        {--from= : Import games scheduled on or after this date}
        {--to= : Import games scheduled on or before this date}';

    protected $description = 'Import baseball game schedules from the configured external baseball API.';

    public function handle(GameScheduleImportService $importService): int
    {
        $query = $this->query();

        if ($query === null) {
            return self::FAILURE;
        }

        $result = $importService->import($query);

        $this->info('Baseball game schedule import finished.');
        $this->line("Created: {$result->created}");
        $this->line("Updated: {$result->updated}");
        $this->line("Skipped: {$result->skipped}");
        $this->line("Errors: {$result->errors}");

        return $result->errors > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @return array<string, string>|null
     */
    private function query(): ?array
    {
        $from = $this->option('from');
        $to = $this->option('to');
        $query = [];

        try {
            if (is_string($from) && $from !== '') {
                $query['from'] = CarbonImmutable::parse($from)->toDateString();
            }

            if (is_string($to) && $to !== '') {
                $query['to'] = CarbonImmutable::parse($to)->toDateString();
            }
        } catch (Throwable) {
            $this->error('The --from and --to options must be valid dates.');

            return null;
        }

        if (isset($query['from'], $query['to']) && $query['from'] > $query['to']) {
            $this->error('The --from option must be before or equal to --to.');

            return null;
        }

        return $query;
    }
}
