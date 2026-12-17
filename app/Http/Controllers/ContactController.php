<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function contact(Request $request){
        // try{
        if($request->isMethod('POST')){
            $validatedData = $request->validate([
                'name' => 'required',
                'phone' => 'required',
                'email' => 'required|email',
                'message' => 'required'
            ], [
                'name.required' => 'Name is required',
                'phone.required' => 'Phone Number is required',
                'Email.required' => 'Email is required',
                'message.required' => 'Message is required',
            ]);
            $contact = new Contact;
            $contact->name = $request->name;
            $contact->email = $request->email;
            $contact->phone = $request->phone;
            $contact->message = $request->message;
            $contact->save();
            return back()->with('success', 'Contact created successfully.');
        }else{
            return view('contact');
        }
        // }catch(\Exception $e){
        //     return $e;
        // }
    }
}
