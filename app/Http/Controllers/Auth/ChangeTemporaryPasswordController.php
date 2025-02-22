<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class ChangeTemporaryPasswordController extends Controller
{
    /**
     * Show the form for changing the temporary password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function showChangeForm(Request $request)
    {
        return view('auth.change-temporary-password')->with(
            ['email' => $request->email]
        );
    }

    /**
     * Change the temporary password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function change(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'temporary_password' => 'required|string',
            'password' => 'required|string|confirmed|min:8',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => [__('The provided email does not match our records.')],
            ]);
        }

        if (!Hash::check($request->temporary_password, $user->password)) {
            throw ValidationException::withMessages([
                'temporary_password' => [__('The provided temporary password does not match our records.')],
            ]);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('login')->with('status', 'Password changed successfully.');
    }
}
