<?php

namespace App\Providers;

use App\Models\Stripe;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema; // <--- ini penting ditambahkan
use Illuminate\Support\ServiceProvider;


class StripeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
{
    if (Schema::hasTable('stripes')) {
        $stripeConfig = \App\Models\Stripe::first();
        if ($stripeConfig) {
            Config::set('stripe.stripe_pk', $stripeConfig->publish_key);
            Config::set('stripe.stripe_sk', $stripeConfig->secret_key);
        }
    }
}
}
