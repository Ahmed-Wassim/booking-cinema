<?php

use App\Domain\Shared\Currency\Services\CurrentCurrencyService;
use App\Http\Middleware\SetCurrentCurrency;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    config(['database.connections.central' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
    DB::purge('central');
    DB::reconnect('central');

    Schema::connection('central')->create('currencies', function (Blueprint $table) {
        $table->id();
        $table->string('code');
        $table->string('name')->nullable();
        $table->string('symbol')->nullable();
        $table->boolean('is_active')->default(true);
        $table->boolean('is_default')->default(false);
    });

    DB::connection('central')->table('currencies')->insert([
        ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€', 'is_active' => 1, 'is_default' => 0],
        ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$', 'is_active' => 1, 'is_default' => 1],
    ]);
});

it('sets currency from Currency header', function () {
    $service = new CurrentCurrencyService();
    $middleware = new SetCurrentCurrency($service);

    $request = Request::create('/');
    $request->headers->set('Currency', 'EUR');
    $request->setLaravelSession(app("session.store"));

    $response = $middleware->handle($request, function ($req) {
        return response('ok');
    });

    expect($service->get())->toBe('EUR');
});

it('sets currency to default when Currency header is missing', function () {
    $service = new CurrentCurrencyService();
    $middleware = new SetCurrentCurrency($service);

    $request = Request::create('/');
    $request->setLaravelSession(app("session.store"));

    $response = $middleware->handle($request, function ($req) {
        return response('ok');
    });

    expect($service->get())->toBe(config('app.currency', 'USD'));
});

it('handles uppercase and lowercase Currency header', function () {
    $service = new CurrentCurrencyService();
    $middleware = new SetCurrentCurrency($service);

    $request = Request::create('/');
    $request->headers->set('Currency', 'eur');
    $request->setLaravelSession(app("session.store"));

    $response = $middleware->handle($request, function ($req) {
        return response('ok');
    });

    expect($service->get())->toBe('EUR');
});
