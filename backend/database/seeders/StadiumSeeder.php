<?php

namespace Database\Seeders;

use App\Enums\StadiumType;
use App\Models\Stadium;
use Illuminate\Database\Seeder;

class StadiumSeeder extends Seeder
{
    /**
     * Seed major NPB home stadiums.
     */
    public function run(): void
    {
        $stadiums = [
            [
                'name' => '東京ドーム',
                'prefecture' => '東京都',
                'city' => '文京区',
                'latitude' => '35.7056000',
                'longitude' => '139.7519000',
                'stadium_type' => StadiumType::Indoor,
            ],
            [
                'name' => '阪神甲子園球場',
                'prefecture' => '兵庫県',
                'city' => '西宮市',
                'latitude' => '34.7214000',
                'longitude' => '135.3616000',
                'stadium_type' => StadiumType::Outdoor,
            ],
            [
                'name' => '横浜スタジアム',
                'prefecture' => '神奈川県',
                'city' => '横浜市',
                'latitude' => '35.4433000',
                'longitude' => '139.6401000',
                'stadium_type' => StadiumType::Outdoor,
            ],
            [
                'name' => 'MAZDA Zoom-Zoom スタジアム広島',
                'prefecture' => '広島県',
                'city' => '広島市',
                'latitude' => '34.3917000',
                'longitude' => '132.4846000',
                'stadium_type' => StadiumType::Outdoor,
            ],
            [
                'name' => '明治神宮野球場',
                'prefecture' => '東京都',
                'city' => '新宿区',
                'latitude' => '35.6745000',
                'longitude' => '139.7177000',
                'stadium_type' => StadiumType::Outdoor,
            ],
            [
                'name' => 'バンテリンドーム ナゴヤ',
                'prefecture' => '愛知県',
                'city' => '名古屋市',
                'latitude' => '35.1859000',
                'longitude' => '136.9470000',
                'stadium_type' => StadiumType::Indoor,
            ],
            [
                'name' => 'みずほPayPayドーム福岡',
                'prefecture' => '福岡県',
                'city' => '福岡市',
                'latitude' => '33.5954000',
                'longitude' => '130.3621000',
                'stadium_type' => StadiumType::Indoor,
            ],
            [
                'name' => 'エスコンフィールドHOKKAIDO',
                'prefecture' => '北海道',
                'city' => '北広島市',
                'latitude' => '42.9949000',
                'longitude' => '141.5489000',
                'stadium_type' => StadiumType::Indoor,
            ],
            [
                'name' => 'ZOZOマリンスタジアム',
                'prefecture' => '千葉県',
                'city' => '千葉市',
                'latitude' => '35.6459000',
                'longitude' => '140.0309000',
                'stadium_type' => StadiumType::Outdoor,
            ],
            [
                'name' => '楽天モバイルパーク宮城',
                'prefecture' => '宮城県',
                'city' => '仙台市',
                'latitude' => '38.2565000',
                'longitude' => '140.9025000',
                'stadium_type' => StadiumType::Outdoor,
            ],
            [
                'name' => '京セラドーム大阪',
                'prefecture' => '大阪府',
                'city' => '大阪市',
                'latitude' => '34.6693000',
                'longitude' => '135.4761000',
                'stadium_type' => StadiumType::Indoor,
            ],
            [
                'name' => 'ベルーナドーム',
                'prefecture' => '埼玉県',
                'city' => '所沢市',
                'latitude' => '35.7686000',
                'longitude' => '139.4205000',
                'stadium_type' => StadiumType::Indoor,
            ],
        ];

        foreach ($stadiums as $stadium) {
            Stadium::query()->updateOrCreate(
                ['name' => $stadium['name']],
                ['external_id' => null, ...$stadium],
            );
        }
    }
}
