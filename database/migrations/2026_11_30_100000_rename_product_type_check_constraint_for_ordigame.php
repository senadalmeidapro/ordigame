<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameTypeConstraint('ordigame_products_type_check');
    }

    public function down(): void
    {
        $this->renameTypeConstraint('products_type_check');
    }

    private function renameTypeConstraint(string $targetName): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        $constraints = DB::table('pg_constraint')
            ->where('conrelid', DB::raw("'products'::regclass"))
            ->where('contype', 'c')
            ->whereRaw("pg_get_constraintdef(oid) ILIKE '%type%'")
            ->pluck('conname');

        if ($constraints->contains($targetName)) {
            return;
        }

        $currentName = $constraints->first();

        if (! $currentName) {
            return;
        }

        $quotedCurrentName = str_replace('"', '""', $currentName);

        DB::statement(sprintf(
            'ALTER TABLE products RENAME CONSTRAINT "%s" TO "%s"',
            $quotedCurrentName,
            $targetName,
        ));
    }
};
