<?php

namespace App\Providers;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Forzar https en todas las URLs que genera Laravel
        // (rutas, assets, redirecciones). Sin esto, detras del
        // proxy de Railway Laravel cree que la pagina es http
        // y el navegador bloquea el pago como "Mixed Content":
        // la pagina esta en https pero el checkout salia en http.
        URL::forceScheme('https');

        // Brevo por API (HTTPS). Railway bloquea el SMTP (puerto 587),
        // por eso Gmail SMTP daba "Connection timed out" y Resend
        // solo dejaba mandar a tu propio correo en plan gratis.
        Mail::extend('brevo', function () {
            return (new BrevoTransportFactory)->create(
                new Dsn('brevo+api', 'default', config('services.brevo.key'))
            );
        });
    }
}
