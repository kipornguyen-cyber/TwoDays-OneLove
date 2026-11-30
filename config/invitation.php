<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SLOT EDIT MANUAL
    |--------------------------------------------------------------------------
    |
    | Semua teks, tanggal, warna, dan foto diundangan diatur dari file ini.
    | Ganti isi nilainya aja, gak usah sentuh file CSS / JS / Blade.
    |
    */

    'title' => 'Two Days, One Love — Undangan Ultah',

    // Nama yang muncul di tab browser.
    'site_name' => 'Two Days, One Love',

    /*
    | Tanggal & jam countdown utama (format: YYYY-MM-DD HH:MM:SS).
    | Zona waktu diatur di baris 'timezone' bawah.
    */
    'timezone' => 'Asia/Jakarta',

    'cover' => [
        'eyebrow' => 'Save the Date',
        'title' => 'Two Days, One Love',
        'subtitle' => 'Dua hari spesial, satu perayaan bareng',
        'date_line' => '24 & 25 Desember 2026',
        'button' => 'Buka Undangan',
        'hint' => 'Ketuk tombol untuk membuka',
    ],

    // Dua orang yang lagi ulang tahun.
    'people' => [
        [
            'name' => 'Muhammad Rofik',
            'age' => 24,
            'date' => '2026-12-24',
            'date_label' => '24 Desember 2026',
            'day_label' => 'Kamis',
            'tagline' => 'Selamat ulang tahun ke-24!',
            'emoji' => '🎂',
        ],
        [
            'name' => 'Destria Putri',
            'age' => 24,
            'date' => '2026-12-25',
            'date_label' => '25 Desember 2026',
            'day_label' => 'Jumat',
            'tagline' => 'Selamat ulang tahun ke-24!',
            'emoji' => '🎉',
        ],
    ],

    // Countdown utama di bagian atas (paling dekat dengan acara).
    'countdown' => [
        'label' => 'Menuju hari H',
        'target' => '2026-12-24 09:00:00',
    ],

    'event' => [
        'date_line' => '24 & 25 Desember 2026',
        'time' => '09.00 WIB — selesai',
        // Jam mulai acara (dipakai countdown mini di kartu masing-masing).
        'start_time' => '09:00:00',
        'venue' => 'Bukit Waruwangi',
        'address' => 'Bantarwaru, Cinangka, Serang, Banten 42167',
        'note' => 'Datang dari pagi ya, bawa diri & good mood. Jangan telat.',
    ],

    /*
    |--------------------------------------------------------------------------
    | MUSIK LATAR
    |--------------------------------------------------------------------------
    |
    | Taruh file audio (mp3 / wav / m4a) di folder  public/audio/
    | Isi 'src' dengan nama file-nya. Musik mulai nyala setelah tamu menekan
    | tombol "Buka Undangan" (biar kena aturan autoplay browser).
    | Kalau file-nya gak ada atau 'enabled' di false, tombol musik disembunyiin.
    |
    */
    'music' => [
        'enabled' => true,
        'src' => 'audio/music.wav',
        'volume' => 0.55,
    ],

    /*
    |--------------------------------------------------------------------------
    | PETA LOKASI
    |--------------------------------------------------------------------------
    |
    | 'query' kosong  -> otomatis pakai  event.address  di atas.
    |                     Bisa juga diisi koordinat biar pin-nya pas:
    |                     '-6.2312257,105.9116758'
    | 'embed'         -> diisi kalau mau pakai iframe embed Google Maps
    |                     milik sendiri (diprioritaskan di atas 'query').
    | 'link'          -> diisi kalau tombol harus nunjuk tempat lain.
    | 'enabled' false -> bagian peta gak ditampilin sama sekali.
    |
    | Koordinat Bukit Waruwangi (Wisata Agro) dari Google Maps:
    | -6.2312257, 105.9116758
    |
    */
    'map' => [
        'enabled' => true,
        'title' => 'Lokasi Acara',
        'query' => '-6.2312257,105.9116758',
        'zoom' => 16,
        'embed' => '',
        'link' => '',
        'button' => 'Buka di Google Maps',
    ],

    /*
    |--------------------------------------------------------------------------
    | RUNDOWN HARI H
    |--------------------------------------------------------------------------
    |
    | 'highlight' => true bikin barisnya ke-efek emas (buat momen utama).
    |
    */
    'rundown' => [
        'title' => 'Rundown',
        'subtitle' => 'Rencana hari H — 24 & 25 Desember 2026',
        'items' => [
            ['time' => '09.00', 'title' => 'Ropik jemput princess di gang rumah princess'],
            ['time' => '10.00', 'title' => 'Pick up cake'],
            ['time' => '11.30', 'title' => 'Photobooth birthday'],
            ['time' => '12.30', 'title' => 'Otw Bukit Waruwangi'],
            ['time' => '13.30', 'title' => 'Celebrate a birthday di Bukit Waruwangi', 'highlight' => true],
            ['time' => '16.30', 'title' => 'Otw pulang'],
            ['time' => '17.30', 'title' => 'Sunset date', 'note' => 'semoga cuaca cerah'],
            ['time' => '18.00', 'title' => 'Anter princess pulang'],
            ['time' => '19.30', 'title' => 'Pulang'],
        ],
    ],

    'dresscode' => [
        'title' => 'Dresscode',
        'subtitle' => 'Santai aja, yang penting nyaman',
        'description' => 'Tampil santai tapi tetap kece dengan nuansa abu-abu dan hitam. Kaos polos, kemeja kasual, jeans, sama sneakers udah cukup. Gak usah nebus baju baru — yang penting nyaman, pede, dan gak gerah.',
        'outfits' => [
            ['img' => 'outfits/outfit-1.svg', 'title' => 'Kaos polos', 'note' => 'Abu-abu / hitam'],
            ['img' => 'outfits/outfit-2.svg', 'title' => 'Kemeja kasual', 'note' => 'Boleh dibuka, kaos di dalam'],
            ['img' => 'outfits/outfit-3.svg', 'title' => 'Dress santai', 'note' => 'Potongan simpel, gak ribet'],
            ['img' => 'outfits/outfit-4.svg', 'title' => 'Sneakers', 'note' => 'Sepatu kets, jalan nyaman'],
        ],
        'colors' => [
            ['hex' => '#0f0e0c', 'name' => 'Hitam Pekat'],
            ['hex' => '#2b2b2b', 'name' => 'Abu Tua'],
            ['hex' => '#7a7a7a', 'name' => 'Abu Medium'],
            ['hex' => '#d0d0d0', 'name' => 'Abu Muda'],
        ],
        'dos' => [
            'Kaos polos atau kemeja kasual',
            'Celana jeans / chino yang nyaman',
            'Sneakers atau sepatu kets',
        ],
        'donts' => [
            'Jas, dasi, atau outfit kantor',
            'Sepatu pantofel atau hak tinggi',
            'Warna neon yang nyala banget',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | JOURNEY — foto kita berdua, dari awal ketemu sampai sekarang
    |--------------------------------------------------------------------------
    |
    | Taruh file foto lo di folder  public/photos/
    | Lalu daftarkan di sini. Urutan = urutan tampil (urut waktu).
    | Kalau file-nya belum ada, tile-nya otomatis jadi placeholder.
    |
    | Contoh:
    |   ['photo' => 'photos/2023-ketemu.jpg', 'year' => '2023',
    |    'title' => 'Pertama ketemu', 'note' => 'Waktu itu masih canggung'],
    |
    */
    'journey' => [
        'title' => 'Perjalanan Kita',
        'subtitle' => 'Dari awal ketemu sampai sekarang',
        'items' => [
            ['photo' => 'photos/journey-1.jpeg', 'year' => '28 Maret 2026', 'title' => 'Pertama ketemu', 'note' => 'Semuanya bermula dari sini'],
            ['photo' => 'photos/journey-2.jpeg', 'year' => '28 Maret 2026', 'title' => 'Ngobrol tiap hari', 'note' => 'Dari basa-basi jadi kangen'],
            ['photo' => 'photos/journey-3.jpeg', 'year' => '16 Mei 2026', 'title' => 'Jalan pertama kali', 'note' => 'Deg-degan tapi seru'],
            ['photo' => 'photos/journey-4.jpeg', 'year' => '26 Juni 2026', 'title' => 'Lewatin drama bareng', 'note' => 'Tetap saling pegang'],
            ['photo' => 'photos/journey-5.jpeg', 'year' => '26 Juli 2026', 'title' => 'Makin dekat', 'note' => 'Satu frekuensi banget'],
            ['photo' => 'photos/journey-6.jpeg', 'year' => '14 November 2026', 'title' => 'Sampai sekarang', 'note' => 'Dan ini baru permulaan'],
        ],
    ],

    'share' => [
        'title' => 'Bagiin ke temen-temen',
        'button' => 'Bagikan ke WhatsApp',
        'message' => 'Halo! Kita lagi ulang tahun nih, 24 & 25 Desember 2026. Mampir ya 👉 ',
    ],

    'footer' => [
        'text' => 'Dibuat oleh Kipor',
    ],

];
