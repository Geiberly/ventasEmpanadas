<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_phone', 30)->nullable()->after('customer_document');
            $table->string('customer_address', 255)->nullable()->after('customer_phone');
            $table->string('customer_email', 150)->nullable()->after('customer_address');
            $table->boolean('is_credit')->default(false)->after('notes');
            $table->date('due_date')->nullable()->after('is_credit');
            $table->timestamp('credit_paid_at')->nullable()->after('due_date');
            $table->foreignId('credit_paid_by')->nullable()->after('credit_paid_at')->constrained('users')->nullOnDelete();
            $table->text('credit_paid_note')->nullable()->after('credit_paid_by');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['credit_paid_by']);
            $table->dropColumn([
                'customer_phone',
                'customer_address',
                'customer_email',
                'is_credit',
                'due_date',
                'credit_paid_at',
                'credit_paid_by',
                'credit_paid_note',
            ]);
        });
    }
};