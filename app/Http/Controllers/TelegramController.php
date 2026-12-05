<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * Bonus feature: Telegram bot webhook.
 * Set it with: https://api.telegram.org/bot<TOKEN>/setWebhook?url=<APP_URL>/telegram/webhook/<SECRET>
 */
class TelegramController extends Controller
{
    public function webhook(Request $request, string $secret): JsonResponse
    {
        abort_unless(hash_equals((string) config('services.telegram.secret'), $secret), 403);

        $chatId = (string) $request->input('message.chat.id');
        $text = trim((string) $request->input('message.text'));

        if ($chatId === '' || $text === '') {
            return response()->json(['ok' => true]);
        }

        [$command, $argument] = array_pad(explode(' ', $text, 2), 2, '');
        $user = User::where('telegram_chat_id', $chatId)->first();

        $reply = match (strtolower($command)) {
            '/start' => "Welcome to the library bot.\n/link CODE - link your account\n/search TEXT - find books\n/myloans - your loans",
            '/link' => $this->link($chatId, trim($argument)),
            '/search' => $this->search(trim($argument)),
            '/myloans' => $user ? $this->myLoans($user) : 'Please link your account first with /link CODE.',
            default => 'Unknown command. Send /start for help.',
        };

        $this->send($chatId, $reply);

        return response()->json(['ok' => true]);
    }

    private function link(string $chatId, string $code): string
    {
        $user = $code !== '' ? User::where('telegram_link_code', strtoupper($code))->first() : null;

        if (! $user) {
            return 'Invalid or expired code.';
        }

        $user->update(['telegram_chat_id' => $chatId, 'telegram_link_code' => null]);

        return "Linked to {$user->name}.";
    }

    private function search(string $term): string
    {
        $books = Book::search($term)->orderBy('title')->limit(5)->get();

        if ($books->isEmpty()) {
            return 'No books found.';
        }

        return $books->map(fn (Book $b) => "{$b->title} ({$b->available_copies} available)")->implode("\n");
    }

    private function myLoans(User $user): string
    {
        $loans = Loan::with('book')->active()->where('user_id', $user->id)->orderBy('due_at')->get();

        if ($loans->isEmpty()) {
            return 'You have no active loans.';
        }

        return $loans->map(fn (Loan $l) => "{$l->book->title} - due {$l->due_at->toDateString()}".($l->display_status === 'overdue' ? ' (OVERDUE)' : ''))->implode("\n");
    }

    private function send(string $chatId, string $text): void
    {
        $token = config('services.telegram.token');

        if ($token) {
            Http::post("https://api.telegram.org/bot{$token}/sendMessage", ['chat_id' => $chatId, 'text' => $text]);
        }
    }
}
