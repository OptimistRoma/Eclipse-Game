<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'email', 'bio']);

        if ($request->filled('password')) {
            $data['password'] = $request->string('password');
        }

        Auth::user()->update($data);

        return redirect()->route('cabinet')->with('success', 'Профиль обновлён.');
    }
}
