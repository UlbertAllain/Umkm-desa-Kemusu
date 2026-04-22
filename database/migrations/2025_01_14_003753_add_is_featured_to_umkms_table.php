<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsFeaturedToUmkmsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('umkms', function (Blueprint $table) {
        $table->boolean('is_featured')->default(false)->after('contact');
    });
}

public function down()
{
    Schema::table('umkms', function (Blueprint $table) {
        $table->dropColumn('is_featured');
    });
}

}
