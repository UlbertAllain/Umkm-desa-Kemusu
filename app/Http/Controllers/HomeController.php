<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\UMKM;


class HomeController extends Controller
{
    public function index()
    {
        // Data UMKM Unggulan
        $featuredUmkms = UMKM::where('is_featured', true)->get();
    
        // Data UMKM yang tidak termasuk UMKM Unggulan
        $filteredUmkms = UMKM::where('is_featured', false)->get();
    
        return view('home', compact('featuredUmkms', 'filteredUmkms'));
    }
    

   

}
