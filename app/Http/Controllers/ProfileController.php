<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /** Generates a one-time code the user sends to the Telegram bot: /link CODE */
    public function telegramCode(Request $request): RedirectResponse
    {
        $code = strtoupper(Str::random(8));
        $request->user()->update(['telegram_link_code' => $code]);

        return back()->with('success', __('messages.telegram_code_hint', ['code' => $code]));
    }
}
