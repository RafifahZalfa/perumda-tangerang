<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('public.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $user->update($request->only('name', 'email'));
        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function destroy()
    {
        $user = Auth::user();
        $user->delete();
        return redirect('/')->with('success', 'Akun berhasil dihapus.');
    }
}
