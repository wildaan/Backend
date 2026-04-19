<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE SCHEMA IF NOT EXISTS transaction');

        Schema::create('transaction.tr_transaction', function (Blueprint $table) {
            $table->increments('tr_transaction_id');
            $table->uuid('tr_transaction_uuid')
                  ->unique()
                  ->default(DB::raw('gen_random_uuid()'));
            
            // New UUID based relation placed after transaction_uuid
            $table->uuid('tr_transaction_ms_coa_uuid');
            
            $table->date('tr_transaction_date');
            $table->text('tr_transaction_desc')->nullable();
            $table->decimal('tr_transaction_debit', 18, 2)->default(0);
            $table->decimal('tr_transaction_credit', 18, 2)->default(0);
            $table->smallInteger('tr_transaction_status')
                  ->default(1)
                  ->comment('1=active, 0=inactive');
            $table->timestamp('tr_transaction_created_date')
                  ->default(DB::raw('NOW()'));
            $table->timestamp('tr_transaction_updated_date')
                  ->default(DB::raw('NOW()'));

            // Foreign key to coa_uuid
            $table->foreign('tr_transaction_ms_coa_uuid', 'fk_tr_transaction_coa_uuid')
                  ->references('ms_coa_uuid')
                  ->on('master.ms_coa')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
        });

        // Index tambahan
        DB::statement('
            CREATE INDEX idx_tr_transaction_date
            ON transaction.tr_transaction (tr_transaction_date)
        ');
        DB::statement('
            CREATE INDEX idx_tr_transaction_coa_uuid
            ON transaction.tr_transaction (tr_transaction_ms_coa_uuid)
        ');
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction.tr_transaction');
    }
};
