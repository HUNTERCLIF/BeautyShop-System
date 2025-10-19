<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('national_id')->nullable()->after('phone');
            $table->string('photo')->nullable()->after('national_id');
            $table->string('id_front_image')->nullable()->after('photo');
            $table->string('id_back_image')->nullable()->after('id_front_image');
            $table->text('address')->nullable()->after('id_back_image');
            $table->date('date_of_birth')->nullable()->after('address');
            $table->date('employment_date')->nullable()->after('date_of_birth');
        });
    }

    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'national_id',
                'photo', 
                'id_front_image',
                'id_back_image',
                'address',
                'date_of_birth',
                'employment_date'
            ]);
        });
    }
};