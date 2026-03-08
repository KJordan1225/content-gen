<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GeneratedContent;

class ContentController extends Controller
{
    public function GenerateContentMain(){
        $contents = GeneratedContent::latest()->get();
        return view('admin.backend.contents.all_contents', compact('contents'));
    }
    /// End Method


    
}
