<?php

namespace App\Console\Commands;

use App\Models\FoundItem;
use App\Models\LostItem;
use Illuminate\Console\Command;

class MongoIndexes extends Command
{
    protected $signature = 'mongo:indexes';

    protected $description = 'Membuat index MongoDB (text, 2dsphere, compound) untuk lost_items dan found_items';

    public function handle(): int
    {
        LostItem::raw(function ($koleksi) {
            $koleksi->createIndex(
                ['item_name' => 'text', 'location' => 'text', 'description' => 'text'],
                ['name' => 'teks_lost_items', 'default_language' => 'none']
            );
            $koleksi->createIndex(['lokasi' => '2dsphere'], ['name' => 'geo_lost_items']);
            $koleksi->createIndex(['category' => 1, 'status' => 1], ['name' => 'kategori_status_lost']);
            $koleksi->createIndex(['user_id' => 1], ['name' => 'user_lost']);
        });
        $this->info('Index lost_items dibuat.');

        FoundItem::raw(function ($koleksi) {
            $koleksi->createIndex(
                ['item_name' => 'text', 'location' => 'text', 'description' => 'text'],
                ['name' => 'teks_found_items', 'default_language' => 'none']
            );
            $koleksi->createIndex(['lokasi' => '2dsphere'], ['name' => 'geo_found_items']);
            $koleksi->createIndex(['category' => 1, 'status' => 1], ['name' => 'kategori_status_found']);
            $koleksi->createIndex(['user_id' => 1], ['name' => 'user_found']);
            $koleksi->createIndex(['lost_item_id' => 1], ['name' => 'lost_item_found']);
        });
        $this->info('Index found_items dibuat.');

        return self::SUCCESS;
    }
}
