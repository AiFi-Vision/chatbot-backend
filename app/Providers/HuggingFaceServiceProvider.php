<?php

namespace App\Providers;

use App\Services\HuggingFace;
use Illuminate\Support\ServiceProvider;

class HuggingFaceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind('huggingface', function () {
            $accessToken = config('huggingface.access_token');
            return new HuggingFace(
                accessToken: $accessToken
            );
        });
    }

    public function boot(): void
    {
    }
}
