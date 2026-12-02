<?php

use Illuminate\Support\Facades\Blade;

it('renders documentation markdown with the existing component alias', function () {
    $html = Blade::render('<x-buk-markdown class="docs">## Getting started</x-buk-markdown>');

    expect($html)
        ->toContain('class="docs"')
        ->toContain('<h2>Getting started</h2>');
});

it('preserves documentation heading anchors without changing fenced code', function () {
    $html = Blade::render('<x-buk-markdown anchors>{{ $markdown }}</x-buk-markdown>', [
        'markdown' => "# Introduction\n\n## Getting started\n\n```markdown\n## Code example\n```",
    ]);

    expect($html)
        ->toContain('<a class="anchor" name="getting-started"></a>')
        ->not->toContain('name="introduction"')
        ->not->toContain('name="code-example"')
        ->toContain('## Code example');
});

it('supports github flavored markdown', function () {
    $html = Blade::render('<x-buk-markdown flavor="github">~~Removed~~</x-buk-markdown>');

    expect($html)->toContain('<del>Removed</del>');
});
