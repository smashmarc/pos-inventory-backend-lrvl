<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->enum('status', [
                'draft', 'pending_approval', 'sent',
                'partial', 'received', 'closed', 'cancelled',
            ])->default('draft')->change();

            $table->date('expected_delivery_date')->nullable()->after('notes');
            $table->text('approval_notes')->nullable()->after('expected_delivery_date');
            $table->timestamp('approved_at')->nullable()->after('approval_notes');
            $table->timestamp('supplier_confirmed_at')->nullable()->after('approved_at');
            $table->date('supplier_confirmed_delivery_date')->nullable()->after('supplier_confirmed_at');
            $table->timestamp('closed_at')->nullable()->after('supplier_confirmed_delivery_date');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn([
                'expected_delivery_date',
                'approval_notes',
                'approved_at',
                'supplier_confirmed_at',
                'supplier_confirmed_delivery_date',
                'closed_at',
            ]);

            $table->enum('status', ['draft', 'pending_approval', 'sent', 'partial', 'received', 'cancelled'])
                ->default('draft')
                ->change();
        });
    }
};
