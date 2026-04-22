<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLocationToUmkmsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('umkms', function (Blueprint $table) {
        $table->decimal('latitude', 10, 8)->nullable(); // Untuk menyimpan koordinat lintang
        $table->decimal('longitude', 11, 8)->nullable(); // Untuk menyimpan koordinat bujur
        $table->string('google_maps_url')->nullable(); // Alternatif jika ingin menyimpan URL
    });
}

public function down()
{
    Schema::table('umkms', function (Blueprint $table) {
        $table->dropColumn(['latitude', 'longitude', 'google_maps_url']);
    });
}

}
