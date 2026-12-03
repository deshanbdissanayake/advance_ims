<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_categories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name');
            $table->boolean('allows_fractional')->default(false);
            $table->boolean('active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
        Schema::table('items', function (Blueprint $table) {
            $table->string('name')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('item_categories')->restrictOnDelete();
            $table->foreignId('base_unit_id')->nullable()->constrained('units')->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
        });
        Schema::create('item_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained()->restrictOnDelete();
            $table->decimal('conversion_factor', 18, 6);
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->unique(['item_id', 'unit_id']);
        });

        // Preserve the existing catalogue and its legacy labels for current reports.
        foreach (DB::table('items')->orderBy('id')->get() as $item) {
            $categoryId = null;
            $unitId = null;
            if (trim((string) $item->category) !== '') {
                $categoryId = DB::table('item_categories')->where('name', $item->category)->value('id');
                $categoryId ??= DB::table('item_categories')->insertGetId([
                    'code' => 'LEGACY-'. $item->id, 'name' => $item->category, 'active' => true,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
            if (trim((string) $item->unit) !== '') {
                $unitId = DB::table('units')->where('code', $item->unit)->value('id');
                $unitId ??= DB::table('units')->insertGetId([
                    'code' => $item->unit, 'name' => $item->unit, 'allows_fractional' => true, 'active' => true,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
            DB::table('items')->where('id', $item->id)->update([
                'name' => $item->description ?: $item->item_code, 'category_id' => $categoryId, 'base_unit_id' => $unitId,
            ]);
            if ($unitId) DB::table('item_units')->insert([
                'item_id' => $item->id, 'unit_id' => $unitId, 'conversion_factor' => 1, 'active' => true,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        foreach (['view-items', 'manage-items', 'view-item-categories', 'manage-item-categories', 'view-units', 'manage-units'] as $permission) {
            DB::table('permissions')->insertOrIgnore([
                'name' => $permission, 'module' => 'item-masters',
                'description' => ucfirst(str_replace('-', ' ', $permission)), 'status' => 'active',
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $fullAccess = DB::table('permissions')->where('name', 'full-access')->value('id');
        $roleIds = DB::table('permission_role')->where('permission_id', $fullAccess)->pluck('role_id');
        $permissionIds = DB::table('permissions')->where('module', 'item-masters')->pluck('id');
        foreach ($roleIds as $roleId) foreach ($permissionIds as $permissionId) {
            DB::table('permission_role')->insertOrIgnore(['role_id' => $roleId, 'permission_id' => $permissionId]);
        }
    }

    public function down(): void
    {
        $ids = DB::table('permissions')->where('module', 'item-masters')->pluck('id');
        DB::table('permission_role')->whereIn('permission_id', $ids)->delete();
        DB::table('permission_user')->whereIn('permission_id', $ids)->delete();
        DB::table('permissions')->whereIn('id', $ids)->delete();
        Schema::dropIfExists('item_units');
        Schema::table('items', function (Blueprint $table) {
            foreach (['category_id', 'base_unit_id', 'created_by', 'updated_by'] as $column) $table->dropConstrainedForeignId($column);
            $table->dropColumn(['name', 'notes']);
        });
        Schema::dropIfExists('units');
        Schema::dropIfExists('item_categories');
    }
};
