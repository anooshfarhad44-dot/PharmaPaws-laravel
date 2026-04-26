<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Mail\TransportManager;
use App\Mail\SendGridTransport;

class MailServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->afterResolving(TransportManager::class, function ($manager) {
            $manager->extend('sendgrid', function ($app) {
                $config = $app['config']->get('services.sendgrid', []);
                
                return new SendGridTransport(
                    $app['guzzle'],
                    $config['api_key']
                );
            });
        });
    }
}
