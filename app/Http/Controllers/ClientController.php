<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{

    public function dashboard()
    {
        $contacts = Auth::user()->contacts()->latest()->get();
        return view('frontend.client-dashboard', compact('contacts'));
    }
    /**
     * Menampilkan halaman kelola klien.
     */
    public function index(Request $request): View
    {
        // Ambil data user dengan role 'client'
        $clients = User::where('role', 'client')->latest()->paginate(5);
        $clientToEdit = $request->query('edit_client_id') ? User::where('role', 'client')->findOrFail($request->query('edit_client_id')) : null;

        return view('admin.kelola-klien', compact('clients', 'clientToEdit'));
    }

    /**
     * Menyimpan klien baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'client', // Tetapkan role sebagai 'client'
        ]);

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('clients', 'public');
            $user->profile_photo_path = $logoPath;
            $user->save();
        }

        return redirect()->route('admin.clients.index')->with('success', 'Klien baru berhasil ditambahkan.');
    }

    /**
     * Memperbarui data klien yang sudah ada.
     */
    public function update(Request $request, User $client): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $client->id,
            'password' => 'nullable|string|min:8|confirmed',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $client->name = $validated['name'];
        $client->email = $validated['email'];

        if ($request->filled('password')) {
            $client->password = Hash::make($validated['password']);
        }

        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if ($client->profile_photo_path && Storage::disk('public')->exists($client->profile_photo_path)) {
                Storage::disk('public')->delete($client->profile_photo_path);
            }
            // Simpan logo baru
            $logoPath = $request->file('logo')->store('clients', 'public');
            $client->profile_photo_path = $logoPath;
        }

        $client->save();

        return redirect()->route('admin.clients.index', ['edit_client_id' => $client->id])->with('success', 'Data klien berhasil diperbarui.');
    }

    /**
     * Menghapus klien dari database.
     */
    public function destroy(User $client): RedirectResponse
    {
        // Pastikan hanya klien yang dihapus
        if ($client->role !== 'client') {
            abort(403);
        }

        if ($client->profile_photo_path && Storage::disk('public')->exists($client->profile_photo_path)) {
            Storage::disk('public')->delete($client->profile_photo_path);
        }

        $client->delete();

        return redirect()->route('admin.clients.index')->with('success', 'Klien berhasil dihapus.');
    }
}
