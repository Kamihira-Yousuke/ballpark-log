<?php

namespace App\Models;

use App\Enums\StadiumType;
use Database\Factories\StadiumFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['external_id', 'name', 'prefecture', 'city', 'latitude', 'longitude', 'stadium_type'])]
class Stadium extends Model
{
    /** @use HasFactory<StadiumFactory> */
    use HasFactory;

    public function games(): HasMany
    {
        return $this->hasMany(Game::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'stadium_type' => StadiumType::class,
        ];
    }
}
