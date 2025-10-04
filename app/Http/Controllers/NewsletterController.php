<?php

namespace App\Http\Controllers;

use App\Models\newsletters;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function index()
    {
        $newsletters = newsletters::all();
        return view('admin.pages.newsletters.newsletter', compact('newsletters'));
    }

    // Store a new newsletter subscription
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletters,email',
        ]);

        newsletters::create($request->only('email'));

        return redirect()->to(url()->previous())->with('success', 'Subscription successful!');
    }

    // Destroy a newsletter
    public function destroy($id)
    {
        $newsletter = Newsletters::findOrFail($id);
        $newsletter->delete();

        return redirect()->route('show.newsletters')->with('success', 'Newsletter deleted successfully!');
    }
}
