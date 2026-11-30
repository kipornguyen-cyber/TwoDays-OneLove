<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $invitation = config('invitation');

    $musicSrc = $invitation['music']['src'] ?? null;

    if (! ($invitation['music']['enabled'] ?? false) || ! $musicSrc || ! File::exists(public_path($musicSrc))) {
        $musicSrc = null;
    }

    $mapQuery = trim((string) ($invitation['map']['query'] ?? ''));

    if ($mapQuery === '') {
        $mapQuery = (string) ($invitation['event']['address'] ?? '');
    }

    $mapEmbed = '';
    $mapLink = '';

    if ($invitation['map']['enabled'] ?? true) {
        $mapEmbed = trim((string) ($invitation['map']['embed'] ?? ''));

        if ($mapEmbed === '' && $mapQuery !== '') {
            $mapEmbed = 'https://maps.google.com/maps?q='.rawurlencode($mapQuery)
                .'&z='.((int) ($invitation['map']['zoom'] ?? 16)).'&output=embed';
        }

        $mapLink = trim((string) ($invitation['map']['link'] ?? ''));

        if ($mapLink === '' && $mapQuery !== '') {
            $mapLink = 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($mapQuery);
        }
    }

    return view('invitation', [
        'invitation' => $invitation,
        'to' => request()->query('to'),
        'musicSrc' => $musicSrc,
        'mapEmbed' => $mapEmbed !== '' ? $mapEmbed : null,
        'mapLink' => $mapLink !== '' ? $mapLink : null,
        'js' => [
            'timezone' => $invitation['timezone'],
            'countdown' => $invitation['countdown'],
            'music' => [
                'volume' => (float) ($invitation['music']['volume'] ?? 0.55),
            ],
            'people' => array_map(static fn (array $person): array => [
                'name' => $person['name'],
                'age' => $person['age'],
                'date' => $person['date'],
            ], $invitation['people']),
            'share' => ['message' => $invitation['share']['message']],
        ],
    ]);
})->name('invitation');
