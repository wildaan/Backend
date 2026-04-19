<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master.ms_coa', function (Blueprint $table) {
            $table->increments('ms_coa_id');
            $table->uuid('ms_coa_uuid')
                  ->unique()
                  ->default(DB::raw('gen_random_uuid()'));
            $table->unsignedInteger('ms_coa_category_id');
            $table->string('ms_coa_code', 20)->unique();
            $table->string('ms_coa_name', 255);
            $table->string('ms_coa_type', 50)
                  ->nullable()
                  ->comment('debit / credit / both');
            $table->text('ms_coa_desc')->nullable();
            $table->smallInteger('ms_coa_status')
                  ->default(1)
                  ->comment('1=active, 0=inactive');
            $table->timestamp('ms_coa_created_date')
                  ->default(DB::raw('NOW()'));
            $table->timestamp('ms_coa_updated_date')
                  ->default(DB::raw('NOW()'));

            $table->foreign('ms_coa_category_id', 'fk_ms_coa_category')
                  ->references('ms_coa_category_id')
                  ->on('master.ms_coa_category')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
        });

        // Index tambahan
        DB::statement('
            CREATE INDEX idx_ms_coa_category_id
            ON master.ms_coa (ms_coa_category_id)
        ');
        DB::statement('
            CREATE INDEX idx_ms_coa_code
            ON master.ms_coa (ms_coa_code)
        ');
    }

    public function down(): void
    {
        Schema::dropIfExists('master.ms_coa');
    }
};
