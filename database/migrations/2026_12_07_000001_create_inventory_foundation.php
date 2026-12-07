<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('type', 10)->default('store');
            $table->unsignedTinyInteger('main_slot')->nullable()->unique();
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
        DB::table('locations')->insert([
            ['code' => 'MAIN', 'name' => 'Main Store', 'type' => 'main', 'main_slot' => 1, 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'USED', 'name' => 'Used Items', 'type' => 'used', 'main_slot' => null, 'active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
        Schema::create('opening_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('number', 30)->nullable()->unique();
            $table->uuid('submission_key')->unique();
            $table->date('opening_date');
            $table->string('reference', 150)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 10)->default('draft')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('posted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('posted_at')->nullable();
            $table->foreignId('reversed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reversed_at')->nullable();
            $table->text('reversal_reason')->nullable();
            $table->timestamps();
        });
        Schema::create('opening_stock_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opening_stock_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('unit_id')->constrained('units')->restrictOnDelete();
            $table->foreignId('stock_unit_id')->constrained('units')->restrictOnDelete();
            $table->decimal('quantity', 20, 6);
            $table->decimal('unit_cost', 24, 8);
            $table->decimal('stock_quantity', 20, 6);
            $table->decimal('stock_unit_cost', 24, 10);
            $table->decimal('total_value', 24, 8);
            $table->date('fifo_date');
            foreach (['item_code', 'item_name', 'location_code', 'location_name', 'unit_code', 'stock_unit_code'] as $column) $table->string($column);
            $table->json('conversion_snapshot');
            $table->json('unit_path_ids');
            $table->timestamps();
        });
        Schema::create('stock_opening_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('opening_stock_id')->constrained()->restrictOnDelete();
            $table->unique(['item_id', 'location_id']);
        });
        Schema::create('stock_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('unit_id')->constrained('units')->restrictOnDelete();
            $table->decimal('quantity', 20, 6)->default(0);
            $table->decimal('value', 24, 8)->default(0);
            $table->timestamps();
            $table->unique(['item_id', 'location_id']);
        });
        Schema::create('stock_layers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opening_stock_line_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('unit_id')->constrained('units')->restrictOnDelete();
            $table->date('fifo_date');
            $table->decimal('original_quantity', 20, 6);
            $table->decimal('remaining_quantity', 20, 6);
            $table->decimal('unit_cost', 24, 10);
            $table->decimal('original_value', 24, 8);
            $table->decimal('remaining_value', 24, 8);
            $table->timestamps();
            $table->index(['item_id', 'location_id', 'fifo_date', 'id'], 'stock_layers_fifo_index');
        });
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opening_stock_line_id')->constrained()->restrictOnDelete();
            $table->foreignId('stock_layer_id')->constrained()->restrictOnDelete();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('unit_id')->constrained('units')->restrictOnDelete();
            $table->string('type', 30);
            $table->date('movement_date')->index();
            $table->decimal('quantity', 20, 6);
            $table->decimal('value', 24, 8);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['opening_stock_line_id', 'type']);
        });
        foreach (['view-locations', 'manage-locations', 'view-opening-stock', 'manage-opening-stock', 'post-opening-stock', 'reverse-opening-stock', 'view-stock'] as $name) {
            DB::table('permissions')->insertOrIgnore(['name' => $name, 'module' => 'inventory', 'description' => ucfirst(str_replace('-', ' ', $name)), 'status' => 'active', 'created_at' => now(), 'updated_at' => now()]);
        }
        $fullAccess = DB::table('permissions')->where('name', 'full-access')->value('id');
        foreach (DB::table('permission_role')->where('permission_id', $fullAccess)->pluck('role_id') as $roleId) {
            foreach (DB::table('permissions')->where('module', 'inventory')->pluck('id') as $permissionId) DB::table('permission_role')->insertOrIgnore(['role_id' => $roleId, 'permission_id' => $permissionId]);
        }
    }

    public function down(): void
    {
        $ids = DB::table('permissions')->where('module', 'inventory')->pluck('id');
        DB::table('permission_role')->whereIn('permission_id', $ids)->delete();
        DB::table('permission_user')->whereIn('permission_id', $ids)->delete();
        DB::table('permissions')->whereIn('id', $ids)->delete();
        foreach (['stock_movements', 'stock_layers', 'stock_balances', 'stock_opening_positions', 'opening_stock_lines', 'opening_stocks', 'locations'] as $table) Schema::dropIfExists($table);
    }
};
