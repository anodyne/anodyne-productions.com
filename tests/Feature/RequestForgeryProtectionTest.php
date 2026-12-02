<?php

use Illuminate\Support\Facades\Route;

beforeEach(function () {
    Route::middleware('web')->post('/test-request-forgery', fn () => response('OK'));

    $this->app->detectEnvironment(fn () => 'local');
});

it('accepts same origin browser requests', function () {
    $this->withHeader('Sec-Fetch-Site', 'same-origin')
        ->post('/test-request-forgery')
        ->assertOk();
});

it('rejects requests without a valid origin or csrf token', function () {
    $this->withHeader('Sec-Fetch-Site', 'cross-site')
        ->post('/test-request-forgery')
        ->assertStatus(419);
});

it('accepts a valid csrf token when origin headers are unavailable', function () {
    $this->withSession(['_token' => 'test-csrf-token'])
        ->post('/test-request-forgery', ['_token' => 'test-csrf-token'])
        ->assertOk();
});
