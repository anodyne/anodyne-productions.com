<?php

use App\Filament\Pages\Dashboard;
use App\Filament\Pages\MyProfile;
use App\Support\Documentation;
use Illuminate\Filesystem\Filesystem;

use function Pest\Laravel\get;

beforeEach(function () {
    signInAsAdmin();
});

it('renders pages without errors', function (string $url) {
    get($url)->assertOk();
})->with([
    '/nova',
    '/nova-3',
    '/nova-3/features',
    'dashboard' => [fn () => Dashboard::getUrl()],
    'my profile' => [fn () => MyProfile::getUrl()],
]);

it('renders documentation pages without a docs checkout', function (string $version) {
    $directory = resource_path('views/docs/'.str_replace('.', '_', $version));
    $files = Mockery::mock(Filesystem::class);

    $files->allows('exists')->with("$directory/introduction.md")->andReturn(true);
    $files->allows('get')->with("$directory/introduction.md")->andReturn(<<<'MARKDOWN'
        ---
        title: Introduction
        section: Getting started
        ---

        Welcome to the Nova documentation.
        MARKDOWN);
    $files->allows('get')->with("$directory/navigation.json")->andReturn('[
        {"title": "Getting started", "links": [{"title": "Introduction", "href": "introduction"}]}
    ]');
    $this->app->when(Documentation::class)->needs(Filesystem::class)->give(fn () => $files);

    get("/docs/$version/introduction")
        ->assertOk()
        ->assertSeeText('Welcome to the Nova documentation.');
})->with(['2.6', '2.7', '3.0']);
