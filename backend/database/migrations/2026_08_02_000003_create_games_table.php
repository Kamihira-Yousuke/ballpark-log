<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('external_id')->nullable()->unique();
            $table->foreignId('home_team_id')->constrained('teams')->restrictOnDelete();
            $table->foreignId('away_team_id')->constrained('teams')->restrictOnDelete();
            $table->foreignId('stadium_id')->nullable()->constrained('stadiums')->nullOnDelete();
            $table->dateTime('scheduled_at');
            $table->string('status');
            $table->unsignedTinyInteger('home_score')->nullable();
            $table->unsignedTinyInteger('away_score')->nullable();
            $table->dateTime('result_updated_at')->nullable();
            $table->timestamps();

            $table->index('scheduled_at');
            $table->index('status');
        });

        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            DB::statement(
                'ALTER TABLE games ADD CONSTRAINT games_home_away_team_different CHECK (home_team_id <> away_team_id)'
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
