<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Notification;
use App\Notifications\TemporaryPasswordNotification;

class TemporaryPasswordNotificationController extends Controller
{
    /**
     * Send a new temporary password notification.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Genera una password temporanea
        $temporaryPassword = Str::random(10);

        // Aggiorna la password dell'utente
        $user->password = Hash::make($temporaryPassword);
        $user->save();

        // Invia la notifica con la password temporanea
        Notification::send($user, new TemporaryPasswordNotification($temporaryPassword));

        return back()->with('status', 'temporary-password-sent');
    }
}