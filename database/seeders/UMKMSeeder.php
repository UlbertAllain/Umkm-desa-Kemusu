<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UMKMSeeder extends Seeder
{
    public function run()
    {
        DB::table('umkms')->updateOrInsert(
            ['id' => 15], 
            [
                'latitude' => -7.291561,
                'longitude' => 110.741471,
                'google_maps_url' => 'https://www.google.com/maps?q=-7.291561, 110.741471',
            ]);
            
        DB::table('umkms')->updateOrInsert(
            ['id' => 16], 
            [
                'latitude' => -7.297561,
                'longitude' => 110.726570,
                'google_maps_url' => 'https://www.google.com/maps?q=-7.297561, 110.726570',
            ]);
        
    }
}
