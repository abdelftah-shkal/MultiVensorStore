<?php

namespace App\Http\Middleware;

use App\Models\Cart;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $cartItems = Cart::with('product:id,name,slug,price,image,store_id')
            ->get()
            ->map(function (Cart $item) {
                return [
                    'id' => $item->id,
                    'quantity' => $item->quantity,
                    'product' => [
                        'id' => $item->product?->id,
                        'name' => $item->product?->name,
                        'slug' => $item->product?->slug,
                        'price' => $item->product?->price,
                        'image_url' => $item->product?->image_url,
                    ],
                ];
            })
            ->values();

        return [
            ...parent::share($request),
            'app' => [
                'locale' => app()->getLocale(),
                'currency' => config('app.currency', 'USD'),
            ],
            'auth' => [
                'user' => auth()->user() ? [
                    'id' => auth()->user()->id,
                    'name' => auth()->user()->name,
                    'email' => auth()->user()->email,
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'cart' => [
                'items' => $cartItems,
                'count' => $cartItems->sum('quantity'),
            ],
            'notifications' => fn () => $request->user()
                ? $request->user()
                    ->unreadNotifications()
                    ->latest()
                    ->take(10)
                    ->get()
                : [],
        ];
    }
}
