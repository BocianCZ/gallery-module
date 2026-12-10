<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('gallery__galleries', function (Blueprint $table) {
            // a Media module folder: when set, the gallery shows that folder's images instead of hand-picked ones
            $table->unsignedInteger('folder_id')->nullable()->after('description');
            $table->boolean('include_subfolders')->default(false)->after('folder_id');
        });
    }

    public function down()
    {
        Schema::table('gallery__galleries', function (Blueprint $table) {
            $table->dropColumn(['folder_id', 'include_subfolders']);
        });
    }
};
