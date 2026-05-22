<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubscriptionRequest;
use App\Services\SubscriptionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SubscriptionController extends Controller
{
    public function create(): View
    {
        return view('subscriptions.create');
    }

    public function store(StoreSubscriptionRequest $request, SubscriptionService $service): RedirectResponse
    {
        $result = $service->subscribe(
            $request->validated('url'),
            $request->validated('email'),
        );

        return redirect()->route('home')->with('status', $result->message());
    }

    public function confirm(string $token, SubscriptionService $service): View
    {
        $subscription = $service->confirm($token);

        return view('subscriptions.confirmed', [
            'subscription' => $subscription,
        ]);
    }
}
