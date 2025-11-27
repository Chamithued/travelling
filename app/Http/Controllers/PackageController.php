<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function create(Request $request){
        $validated = $request->validate([
            'title'=>'required|max:20',
            'litdescription'=>'required',
            'image'=>'nullable|image',
        ]);

        Package::create($validated);

        return view('admin.dashboard');

    }

        public function showpackages(){
        return view('admin.packages');
    }
}
