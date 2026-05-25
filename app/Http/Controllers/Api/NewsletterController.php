<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    /**
     * Public subscribe (home page form).
     */
    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:255',
            'locale' => 'nullable|string|in:en,ar',
        ]);

        $email = strtolower(trim($data['email']));

        $existing = NewsletterSubscriber::where('email', $email)->first();

        if ($existing) {
            if ($existing->unsubscribed_at) {
                $existing->update([
                    'unsubscribed_at' => null,
                    'name' => $data['name'] ?? $existing->name,
                    'locale' => $data['locale'] ?? $existing->locale,
                ]);
            } else {
                if (isset($data['name']) && $data['name'] !== null) {
                    $existing->update([
                        'name' => $data['name'],
                        'locale' => $data['locale'] ?? $existing->locale,
                    ]);
                }
            }

            return ['message' => 'Subscribed successfully', 'email' => $email];
        }

        NewsletterSubscriber::create([
            'email' => $email,
            'name' => $data['name'] ?? null,
            'locale' => $data['locale'] ?? null,
        ]);

        return ['message' => 'Subscribed successfully', 'email' => $email];
    }
}
