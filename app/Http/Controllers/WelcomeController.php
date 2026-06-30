<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Banner;
use App\Models\SEOSetting;
use App\Models\Blog;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use App\Mail\UserThankYouMail;
use App\Models\Service;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{


// public function index()
// {
//     $seo = SEOSetting::where('id', 1)->first();

//     $banners = Banner::orderBy('id', 'asc')->get();

//     $blogs = Blog::orderBy('id', 'desc')->take(3)->get();

//     return view("Home.welcome", compact("seo", "banners", "blogs"));
// }
public function index()
{
    $seo = SEOSetting::where('id', 1)->first();

    $banners = Banner::orderBy('id', 'asc')->get();

    $blogs = Blog::orderBy('id', 'desc')->take(3)->get();

    $services = Service::where('is_active', 1)
        ->orderBy('sort_order', 'asc')
        ->orderBy('id', 'desc')
        ->take(6)
        ->get();

    return view("Home.welcome", compact("seo", "banners", "blogs", "services"));
}
    // public function store(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email',
    //         'country'=> 'required',
    //         'phone'=>'nullable',
    //         'message' => 'required|string',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['errors' => $validator->errors()], 422);
    //     }

    //     $contact = Contact::create($request->only(['name', 'email', 'country', 'phone', 'message']));

    //     Mail::to('test@gmail.com')->queue(new ContactMail($contact));

    //     Mail::to($contact->email)->send(new UserThankYouMail($contact->name));

    //     return response()->json(['message' => 'Contact submitted successfully.']);
    // }
}
