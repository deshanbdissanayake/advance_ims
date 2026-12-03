<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->foreignId('conversion_unit_id')->nullable()->constrained('units')->restrictOnDelete();
            $table->decimal('conversion_quantity', 18, 6)->nullable();
            $table->decimal('converted_quantity', 18, 6)->nullable();
        });
        // Retain the old item_units records for compatibility; new writes use only units.
        $oldConversions = DB::table('item_units')->join('items', 'items.id', '=', 'item_units.item_id')
            ->whereColumn('item_units.unit_id', '!=', 'items.base_unit_id')->where('item_units.active', true)
            ->get(['item_units.unit_id', 'items.base_unit_id', 'item_units.conversion_factor'])->groupBy('unit_id');
        foreach ($oldConversions as $unitId => $rows) {
            $definitions = $rows->unique(fn($row) => $row->base_unit_id.':'.$row->conversion_factor);
            if ($definitions->count() !== 1) continue; // Preserve conflicting legacy definitions without guessing.
            $definition = $definitions->first();
            $visited = [$unitId];
            $next = $definition->base_unit_id;
            while ($next !== null && !in_array($next, $visited)) {
                $visited[] = $next;
                $next = DB::table('units')->where('id', $next)->value('conversion_unit_id');
            }
            if ($next !== null) continue;
            DB::table('units')->where('id', $unitId)->update([
                'conversion_unit_id' => $definition->base_unit_id,
                'conversion_quantity' => 1, 'converted_quantity' => $definition->conversion_factor,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->dropConstrainedForeignId('conversion_unit_id');
            $table->dropColumn(['conversion_quantity', 'converted_quantity']);
        });
    }
};
