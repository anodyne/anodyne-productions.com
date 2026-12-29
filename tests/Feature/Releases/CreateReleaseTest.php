<?php

declare(strict_types=1);

use App\Filament\Resources\ReleaseResource\Pages\CreateRelease;
use App\Filament\Resources\ReleaseResource\Pages\ListReleases;
use App\Models\Release;
use Filament\Actions\CreateAction;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Livewire\livewire;

uses()->group('releases');

describe('admin user', function () {
    beforeEach(fn () => signInAsAdmin());

    it('creates a release', function () {
        $releaseData = Release::factory()->make();

        livewire(CreateRelease::class)
            ->fillForm([
                'version' => $releaseData->version,
                'severity' => $releaseData->severity,
                'link' => $releaseData->link,
                'published' => $releaseData->published,
                'release_series_id' => $releaseData->release_series_id,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified();

        assertDatabaseHas(Release::class, [
            'version' => $releaseData->version,
            'severity' => $releaseData->severity,
            'link' => $releaseData->link,
            'published' => $releaseData->published,
            'release_series_id' => $releaseData->release_series_id,
        ]);
    });

    it('requires version, severity, link, and release series', function () {
        livewire(CreateRelease::class)
            ->fillForm([
                'version' => null,
                'severity' => null,
                'link' => null,
                'release_series_id' => null,
            ])
            ->call('create')
            ->assertHasFormErrors([
                'version' => 'required',
                'severity' => 'required',
                'link' => 'required',
                'release_series_id' => 'required',
            ]);
    });
});

describe('staff user', function () {
    beforeEach(fn () => signInAsStaff());

    it('cannot create a release', function () {
        $releaseData = Release::factory()->make();

        livewire(ListReleases::class)
            ->assertActionHidden(CreateAction::class);

        livewire(CreateRelease::class)->assertForbidden();

        assertDatabaseMissing(Release::class, [
            'version' => $releaseData->version,
            'severity' => $releaseData->severity,
            'link' => $releaseData->link,
            'published' => $releaseData->published,
            'release_series_id' => $releaseData->release_series_id,
        ]);
    });
});

describe('standard user', function () {
    beforeEach(fn () => signInAsUser());

    it('cannot create a release', function () {
        $releaseData = Release::factory()->make();

        livewire(CreateRelease::class)
            ->assertForbidden();

        assertDatabaseMissing(Release::class, [
            'version' => $releaseData->version,
            'severity' => $releaseData->severity,
            'link' => $releaseData->link,
            'published' => $releaseData->published,
            'release_series_id' => $releaseData->release_series_id,
        ]);
    });
});

describe('unauthenticated user', function () {
    it('cannot create a release', function () {
        $releaseData = Release::factory()->make();

        livewire(CreateRelease::class)
            ->assertForbidden();

        assertDatabaseMissing(Release::class, [
            'version' => $releaseData->version,
            'severity' => $releaseData->severity,
            'link' => $releaseData->link,
            'published' => $releaseData->published,
            'release_series_id' => $releaseData->release_series_id,
        ]);
    });
});
