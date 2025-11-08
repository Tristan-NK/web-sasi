<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;

class ContactController extends Controller
{
    // Liste tous les contacts
    public function index()
    {
        $contacts = Contact::orderByDesc('created_at')->paginate(20);
        return view('admin.contacts.index', compact('contacts'));
    }
}