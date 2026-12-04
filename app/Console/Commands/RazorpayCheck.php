<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class RazorpayCheck extends Command
{
    protected $signature = 'razorpay:check';

    protected $description = 'Check that the Razorpay API keys in .env are valid and reachable';

    public function handle()
    {
        $keyId = trim((string) config('razorpay.key_id'));
        $keySecret = trim((string) config('razorpay.key_secret'));

        $this->line('Key ID:     ' . ($keyId === '' ? '<error>missing</error>' : $keyId));
        $this->line('Key secret: ' . ($keySecret === '' ? '<error>missing</error>' : 'set (' . strlen($keySecret) . ' chars)'));
        $this->line('Mode:       ' . (str_starts_with($keyId, 'rzp_live_') ? 'LIVE' : (str_starts_with($keyId, 'rzp_test_') ? 'test' : 'unknown')));
        $this->line('Config cache: ' . (app()->configurationIsCached() ? 'cached (run php artisan config:clear after editing .env)' : 'not cached'));

        if ($keyId === '' || $keySecret === '') {
            $this->newLine();
            $this->error('Add RAZORPAY_KEY_ID and RAZORPAY_KEY_SECRET to .env, then run php artisan config:clear.');

            return self::FAILURE;
        }

        if (! str_starts_with($keyId, 'rzp_')) {
            $this->newLine();
            $this->error('This is not a Razorpay Key ID. Real keys start with rzp_test_ (test mode) or rzp_live_ (live mode).');
            $this->line('Get them from the Razorpay Dashboard → Settings → API Keys.');

            return self::FAILURE;
        }

        try {
            $response = Http::withBasicAuth($keyId, $keySecret)
                ->acceptJson()
                ->connectTimeout(10)
                ->timeout(20)
                ->get('https://api.razorpay.com/v1/orders', ['count' => 1]);
        } catch (ConnectionException $e) {
            $this->newLine();
            $this->error('Could not reach Razorpay: ' . $e->getMessage());

            return self::FAILURE;
        }

        if ($response->successful()) {
            $this->newLine();
            $this->info('✓ Razorpay keys are valid. Payments can be created.');

            return self::SUCCESS;
        }

        $this->newLine();
        $this->error('Razorpay rejected the keys (HTTP ' . $response->status() . '): '
            . ($response->json('error.description') ?? 'unknown error'));
        $this->line('Generate a fresh key pair in the Razorpay Dashboard and paste both values into .env.');

        return self::FAILURE;
    }
}
