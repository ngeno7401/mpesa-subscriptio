<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('user_videos', function (Blueprint $table) {
            $table->unsignedBigInteger('views')->default(0)->after('description');
        });
    }

    public function down()
    {
        Schema::table('user_videos', function (Blueprint $table) {
            $table->dropColumn('views');
        });
    }
};