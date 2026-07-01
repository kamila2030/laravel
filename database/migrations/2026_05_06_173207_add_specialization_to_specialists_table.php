<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('specialists', function (Blueprint $table) {
            $table->string('specialization')->after('name')->nullable();
            $table->integer('experience_years')->after('specialization')->default(0);
            $table->text('bio')->after('experience_years')->nullable();
            $table->json('achievements')->after('bio')->nullable();
            $table->boolean('is_top')->default(false);
        });
    }

    public function down()
    {
        Schema::table('specialists', function (Blueprint $table) {
            $table->dropColumn(['specialization', 'experience_years', 'bio', 'achievements', 'is_top']);
        });
    }
};