<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    /**
     * Tampilkan halaman kelola pesan untuk admin dengan filter dan pagination.
     */
    public function adminIndex(Request $request): View
    {
        $query = Contact::latest();
        // Gunakan paginate() untuk mendapatkan LengthAwarePaginator
        $contacts = $query->paginate(15)->withQueryString();

        return view('admin.contact', compact('contacts'));
    }

    /**
     * Tampilkan halaman respons pesan untuk admin.
     */
    public function showResponse(Contact $contact): View
    {
        return view('admin.contact-show', compact('contact'));
    }

    /**
     * Simpan respons admin ke pesan kontak.
     */
    public function updateResponse(Request $request, Contact $contact): RedirectResponse
    {
        $validated = $request->validate([
            'response' => 'required|string',
            'status' => 'required|in:pending,responded',
        ]);

        $contact->update($validated);

        return redirect()->route('admin.contacts.index')->with('success', 'Respons berhasil dikirim.');
    }


    public function index()
    {
        // Tetap menggunakan ->get() karena ini adalah dashboard klien pribadi
        $contacts = Auth::user()->contacts()->latest()->get();
        return view('frontend.client-dashboard', compact('contacts'));
    }

    /**
     * Simpan pesan dari formulir kontak.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        if (Auth::check()) {
            $validated['user_id'] = Auth::id();
        }

        Contact::create($validated);

        return redirect()->route('f.contact')->with('success', 'Terima kasih! Pesan Anda telah dikirim dan akan kami proses.');
    }
}
