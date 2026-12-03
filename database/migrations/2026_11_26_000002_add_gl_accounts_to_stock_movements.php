<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['requisition_issued_items', 'grn_items'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                // Nullable only for historical records; new postings require a selected account.
                $table->foreignId('gl_account_id')->nullable()->constrained('gl_accounts')->restrictOnDelete();
                $table->string('gl_account_number', 100)->nullable();
                $table->char('gl_source_key', 64)->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['grn_items', 'requisition_issued_items'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropConstrainedForeignId('gl_account_id');
                $table->dropColumn(['gl_account_number', 'gl_source_key']);
            });
        }
    }
};
