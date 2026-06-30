<?php

namespace App\Http\Controllers;
use App\Models\SEOSetting;

class AboutController extends Controller
{
    //
   public function index()
{
    $seo = SEOSetting::where('id', 2)->first();

    return view("Home.about-us", compact("seo"));
}
}
