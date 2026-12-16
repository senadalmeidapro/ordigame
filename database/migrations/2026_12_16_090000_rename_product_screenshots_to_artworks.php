<?php

use App\Models\Catalog\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('media')) {
            return;
        }

        DB::table('media')
            ->where('model_type', Product::class)
            ->where('collection_name', 'screenshots')
            ->update(['collection_name' => 'artworks']);
    }

    public function down(): void
    {
        if (! Schema::hasTable('media')) {
            return;
        }

        DB::table('media')
            ->where('model_type', Product::class)
            ->where('collection_name', 'artworks')
            ->update(['collection_name' => 'screenshots']);
    }
};
