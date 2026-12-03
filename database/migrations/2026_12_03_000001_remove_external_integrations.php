<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['requisition_issued_items', 'grn_items'] as $tableName) {
            if (Schema::hasColumn($tableName, 'gl_account_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropConstrainedForeignId('gl_account_id');
                    $table->dropColumn(['gl_account_number', 'gl_source_key']);
                });
            }
        }
        $permissionIds = DB::table('permissions')->where('name', 'manage-gl-accounts')->pluck('id');
        foreach (['permission_role', 'permission_user'] as $pivot) {
            DB::table($pivot)->whereIn('permission_id', $permissionIds)->delete();
        }
        DB::table('permissions')->whereIn('id', $permissionIds)->delete();
        Schema::dropIfExists('gl_accounts');
        if (Schema::hasTable('sage300_items') && !Schema::hasTable('items')) Schema::rename('sage300_items', 'items');
    }

    public function down(): void
    {
        if (Schema::hasTable('items')) Schema::rename('items', 'sage300_items');
        (require __DIR__.'/2026_11_26_000001_create_gl_accounts_table.php')->up();
        (require __DIR__.'/2026_11_26_000002_add_gl_accounts_to_stock_movements.php')->up();
    }
};
