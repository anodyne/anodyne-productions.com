<?php

use App\Enums\AddonType;
use App\Enums\CompatibilityStatus;
use App\Filament\Pages\HeartbeatsReport;
use App\Filament\Pages\IncompatibilityReport;
use App\Filament\Pages\MissingVersionProductsReport;
use App\Filament\Pages\MyProfile;
use App\Filament\Pages\NovaStats;
use App\Filament\Pages\RatingsReport;
use App\Filament\Resources\AddonResource;
use App\Filament\Resources\AddonResource\Pages\EditAddon;
use App\Filament\Resources\AddonResource\RelationManagers\ReviewsRelationManager;
use App\Filament\Resources\ExternalContentResource;
use App\Filament\Resources\ReleaseResource;
use App\Filament\Resources\ReleaseResource\Pages\CreateRelease;
use App\Filament\Resources\ReleaseResource\Pages\EditRelease;
use App\Filament\Resources\SponsorResource;
use App\Filament\Resources\SponsorTierResource;
use App\Filament\Resources\UserResource;
use App\Models\Addon;
use App\Models\Compatibility;
use App\Models\Release;
use App\Models\ReleaseSeries;
use App\Models\User;
use Database\Factories\ReviewFactory;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

use function Pest\Laravel\get;
use function Pest\Livewire\livewire;

beforeEach(function () {
    signInAsAdmin();
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

it('shows a single dashboard link in the sidebar', function () {
    $dashboardUrl = route('filament.admin.pages.dashboard');

    $dashboardLinks = collect(Filament::getNavigation())
        ->flatMap(fn ($group) => $group->getItems())
        ->filter(fn ($item) => $item->getUrl() === $dashboardUrl);

    expect($dashboardLinks)->toHaveCount(1);
});

it('keeps authentication actions as labeled buttons', function () {
    auth()->logout();

    get(route('filament.admin.auth.login'))->assertOk()->assertSee('Sign in');
    expect(Action::make('authenticate')->submit('authenticate')->isButton())->toBeTrue();
});

it('renders custom reports and remaining resource lists', function (string $page) {
    get($page::getUrl())->assertOk();
})->with([
    HeartbeatsReport::class,
    IncompatibilityReport::class,
    MissingVersionProductsReport::class,
    NovaStats::class,
    RatingsReport::class,
    AddonResource::class,
    ExternalContentResource::class,
    SponsorResource::class,
    SponsorTierResource::class,
    UserResource::class,
]);

it('filters incompatibility reports by add-on type', function () {
    $user = auth()->user();
    $series = ReleaseSeries::factory()->create();
    $reports = [];

    foreach ([AddonType::Extension, AddonType::Theme] as $type) {
        $addon = Addon::factory()->for($user)->create(['type' => $type]);
        $version = $addon->versions()->create(['version' => '1.0.0', 'published' => true]);

        $reports[] = Compatibility::create([
            'user_id' => $user->id,
            'addon_id' => $addon->id,
            'version_id' => $version->id,
            'release_series_id' => $series->id,
            'status' => CompatibilityStatus::Incompatible,
        ]);
    }

    [$extensionReport, $themeReport] = $reports;

    get(IncompatibilityReport::getUrl())->assertOk();

    livewire(IncompatibilityReport::class)
        ->assertCanSeeTableRecords($reports)
        ->filterTable('type', AddonType::Extension)
        ->assertCanSeeTableRecords([$extensionReport])
        ->assertCanNotSeeTableRecords([$themeReport])
        ->filterTable('type', null)
        ->assertCanSeeTableRecords($reports);
});

it('renders add-on forms, widgets, and review stars', function () {
    $addon = Addon::factory()->for(User::factory())->create();
    $review = ReviewFactory::new()->for($addon)->create(['rating' => 4]);

    get(AddonResource::getUrl('edit', ['record' => $addon]))->assertOk();

    $component = livewire(ReviewsRelationManager::class, [
        'ownerRecord' => $addon,
        'pageClass' => EditAddon::class,
    ])
        ->assertCanSeeTableRecords([$review])
        ->assertSeeHtml('aria-label="4 out of 5 stars"')
        ->mountTableAction(ViewAction::class, $review);

    $instance = $component->instance();
    $schema = $instance->getSchema($instance->getMountedActionSchemaName());

    expect($schema->toHtml())->toContain('aria-label="4 out of 5 stars"', $review->content);
});

it('updates profile information and passwords using the migrated schemas', function () {
    $user = auth()->user();

    livewire(MyProfile::class)
        ->fillForm([
            'name' => 'Updated Name',
            'email' => $user->email,
            'username' => 'updated-user',
            'links' => [['type' => 'website', 'value' => 'https://example.com']],
        ], 'editInfoForm')
        ->call('updateInfo')
        ->assertHasNoFormErrors()
        ->assertNotified()
        ->fillForm([
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ], 'changePasswordForm')
        ->call('updatePassword')
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect($user->fresh()->name)->toBe('Updated Name');
    expect(Hash::check('new-secure-password', $user->fresh()->password))->toBeTrue();
});

it('creates and edits releases using the migrated schemas', function () {
    Http::fake(['api.github.com/*' => Http::response(['body' => 'Release details'])]);
    $series = ReleaseSeries::factory()->create();

    livewire(CreateRelease::class)
        ->fillForm([
            'version' => '9.9.9',
            'severity' => 'patch',
            'release_series_id' => $series->id,
            'date' => now()->toDateString(),
            'link' => 'https://example.com/release',
            'published' => false,
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $release = Release::where('version', '9.9.9')->firstOrFail();
    get(ReleaseResource::getUrl('view', ['record' => $release]))->assertOk();

    livewire(EditRelease::class, ['record' => $release->id])
        ->fillForm(['version' => '9.9.10', 'severity' => 'minor'])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect($release->fresh()->version)->toBe('9.9.10');
    expect($release->fresh()->severity->value)->toBe('minor');
});
