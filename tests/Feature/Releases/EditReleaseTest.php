<?php

use App\Filament\Resources\ReleaseResource\Pages\EditRelease;
use App\Models\Release;
use Filament\Actions\DeleteAction;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\get;
use function Pest\Livewire\livewire;

uses()->group('releases');

beforeEach(fn () => $this->release = Release::factory()->create());

describe('admin user', function () {
    beforeEach(fn () => signInAsAdmin());

    it('fills form with release data', function () {
        livewire(EditRelease::class, ['record' => $this->release->getKey()])
            ->assertFormSet([
                'version' => $this->release->version,
                'severity' => $this->release->severity->value,
                'link' => $this->release->link,
                'notes' => $this->release->notes,
                'upgrade_guide_link' => $this->release->upgrade_guide_link,
                'release_series_id' => $this->release->release_series_id,
            ]);
    });

    it('updates a release', function () {
        $newReleaseData = Release::factory()->make();

        livewire(EditRelease::class, ['record' => $this->release->getKey()])
            ->fillForm([
                'version' => $newReleaseData->version,
                'severity' => $newReleaseData->severity,
                'link' => $newReleaseData->link,
                'published' => $newReleaseData->published,
                'release_series_id' => $newReleaseData->release_series_id,
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified();

        assertDatabaseHas(Release::class, [
            'id' => $this->release->id,
            'version' => $newReleaseData->version,
            'severity' => $newReleaseData->severity,
            'link' => $newReleaseData->link,
            'published' => $newReleaseData->published,
        ]);
    });

    it('can delete a release from the edit page', function () {
        livewire(EditRelease::class, ['record' => $this->release->getKey()])
            ->callAction(DeleteAction::class)
            ->assertNotified();

        assertDatabaseMissing(Release::class, ['id' => $this->release->id]);
    });

    it('requires version, severity, link, and release series', function () {
        livewire(EditRelease::class, ['record' => $this->release->getKey()])
            ->fillForm([
                'version' => null,
                'severity' => null,
                'link' => null,
                'release_series_id' => null,
            ])
            ->call('save')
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

    it('cannot fill form with release data', function () {
        livewire(EditRelease::class, ['record' => $this->release->getKey()])
            ->assertForbidden();
    });

    it('cannot update a release', function () {
        $newReleaseData = Release::factory()->make();

        livewire(EditRelease::class, ['record' => $this->release->getKey()])
            ->assertForbidden();

        assertDatabaseMissing(Release::class, [
            'id' => $this->release->id,
            'version' => $newReleaseData->version,
            'severity' => $newReleaseData->severity,
            'link' => $newReleaseData->link,
            'published' => $newReleaseData->published,
        ]);
    });
});

describe('standard user', function () {
    beforeEach(fn () => signInAsUser());

    it('cannot fill form with release data', function () {
        livewire(EditRelease::class, ['record' => $this->release->getKey()])
            ->assertForbidden();
    });

    it('cannot update a release', function () {
        $newReleaseData = Release::factory()->make();

        livewire(EditRelease::class, ['record' => $this->release->getKey()])
            ->assertForbidden();

        assertDatabaseMissing(Release::class, [
            'id' => $this->release->id,
            'version' => $newReleaseData->version,
            'severity' => $newReleaseData->severity,
            'link' => $newReleaseData->link,
            'published' => $newReleaseData->published,
        ]);
    });
});

describe('unauthenticated user', function () {
    it('redirects guests from the edit release page to login', function () {
        get(EditRelease::getUrl(['record' => $this->release]))
            ->assertRedirectToRoute('filament.admin.auth.login');
    });

    it('cannot fill form with release data', function () {
        livewire(EditRelease::class, ['record' => $this->release->getKey()])
            ->assertForbidden();
    });

    it('cannot update a release', function () {
        $newReleaseData = Release::factory()->make();

        livewire(EditRelease::class, ['record' => $this->release->getKey()])
            ->assertForbidden();

        assertDatabaseMissing(Release::class, [
            'id' => $this->release->id,
            'version' => $newReleaseData->version,
            'severity' => $newReleaseData->severity,
            'link' => $newReleaseData->link,
            'published' => $newReleaseData->published,
        ]);
    });

    it('cannot delete a release', function () {
        livewire(EditRelease::class, ['record' => $this->release->getKey()])
            ->assertForbidden();

        assertDatabaseHas(Release::class, [
            'id' => $this->release->id,
        ]);
    });
});
