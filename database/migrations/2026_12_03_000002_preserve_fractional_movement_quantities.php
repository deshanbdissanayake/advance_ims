<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $quantities = [
        'requisition_issued_items' => 'issued_quantity',
        'return_items' => 'quantity',
        'grn_items' => 'grn_quantity',
        'scrap_items' => 'scrap_quantity',
        'purchase_order_items' => 'quantity',
    ];

    public function up(): void
    {
        foreach ($this->quantities as $tableName => $column) {
            Schema::table($tableName, function (Blueprint $table) use ($column) {
                $table->decimal($column, 15, 4)->change();
            });
        }
    }

    public function down(): void
    {
        foreach ($this->quantities as $tableName => $column) {
            Schema::table($tableName, function (Blueprint $table) use ($column) {
                $table->integer($column)->change();
            });
        }
    }
};
