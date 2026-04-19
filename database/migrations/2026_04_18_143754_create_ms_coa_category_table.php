<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE SCHEMA IF NOT EXISTS master');

        Schema::create('master.ms_coa_category', function (Blueprint $table) {
            $table->increments('ms_coa_category_id');
            $table->uuid('ms_coa_category_uuid')
                  ->unique()
                  ->default(DB::raw('gen_random_uuid()'));
            $table->string('ms_coa_category_name', 255);
            $table->text('ms_coa_category_desc')->nullable();
            $table->smallInteger('ms_coa_category_status')
                  ->default(1)
                  ->comment('1=active, 0=inactive');
            $table->timestamp('ms_coa_category_created_date')
                  ->default(DB::raw('NOW()'));
            $table->timestamp('ms_coa_category_updated_date')
                  ->default(DB::raw('NOW()'));
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master.ms_coa_category');
    }
};
