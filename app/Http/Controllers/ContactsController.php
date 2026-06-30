<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contacts;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactsController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:800',
            'email' => 'nullable|email|max:900',
            'phone' => 'nullable|string|max:900',
            'services' => 'required|string|max:900',
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $contact = Contacts::create([
            'name' => $request->name,
            'email' => $request->email ?? 'welcomeform@gmail.com',
            'phone' => $request->phone,
            'services' => $request->services,
            'message' => $request->message,
        ]);

        Mail::to('test@gmail.com')->send(new ContactFormMail($contact));

        return response()->json([
            'success' => true,
            'message' => 'Your message has been submitted successfully.'
        ]);
    }
}
