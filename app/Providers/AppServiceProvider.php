<?php

declare(strict_types=1);

namespace App\Providers;

use App\Support\EnvValidator;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        Scramble::ignoreDefaultRoutes();
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        EnvValidator::validate();

        RateLimiter::for('api', static function (Request $request): Limit {
            $identifier = Auth::id() ?? $request->ip();

            return Limit::perMinute(60)->by((string) ($identifier ?? 'anonymous'));
        });

        Scramble::configure()
            ->withDocumentTransformers(static function (OpenApi $openApi): void {
                $openApi->secure(
                    SecurityScheme::http('bearer', 'JWT'),
                );
            });
    }
}
