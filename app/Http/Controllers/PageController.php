<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function materi()
    {
        return view('materi', ['materi' => config('gambut.materi')]);
    }

    public function materiDetail(string $key)
    {
        $allMateri = config('gambut.materi');$currentIndex = collect($allMateri)->search(fn ($item) => $item['key'] ===$key);

        abort_unless($currentIndex !== false, 404);

        $materi =$allMateri[$currentIndex];$nextMateri = $allMateri[$currentIndex + 1] ?? null;

        // Pemetaan Gambar, Simulasi, dan Kuis Khusus untuk setiap Sub-Bab
        $subbabExtras = [
            'gambut' => [
                'image' => 'images/lahan_gambut.jpeg',
                'image_caption' => 'Ekosistem lahan gambut basah yang menyimpan cadangan air dan karbon.',
                'sim_partial' => 'sim-peat',
                'sim_script' => 'sim-peat.js',
                'quiz' => [
                    [
                        'q' => 'Mengapa sisa tumbuhan di lahan gambut tidak membusuk sempurna?',
                        'options' => [
                            'Karena tanah gambut sangat kering sepanjang tahun',
                            'Karena kondisi tergenang air sehingga kekurangan oksigen',
                            'Karena suhu udara di rawa terlalu panas'
                        ],
                        'answer' => 1
                    ],
                    [
                        'q' => 'Berapa ketebalan minimal lapisan organik yang umumnya didefinisikan sebagai tanah gambut?',
                        'options' => ['10 cm atau lebih', '25 cm atau lebih', '50 cm atau lebih'],
                        'answer' => 2
                    ]
                ]
            ],
            'hidrologi' => [
                'image' => 'images/lahan_gambut.jpeg',
                'image_caption' => 'Tinggi Muka Air (TMA) menentukan kelembapan dan ketahanan gambut terhadap api.',
                'sim_partial' => 'sim-hydro',
                'sim_script' => 'sim-hydro.js',
                'quiz' => [
                    [
                        'q' => 'Berapa batas kritis Tinggi Muka Air (TMA) gambut agar tidak rentan terbakar?',
                        'options' => ['Lebih dalam dari -40 cm', 'Kurang dari -40 cm di bawah permukaan', 'Tepat di -100 cm'],
                        'answer' => 1
                    ],
                    [
                        'q' => 'Apa dampak kanal drainase yang tidak disekat pada lahan gambut?',
                        'options' => [
                            'Menahan air hujan agar tidak meluap',
                            'Menguras air gambut keluar terus-menerus hingga kering',
                            'Menambah kesuburan mineral tanah gambut'
                        ],
                        'answer' => 1
                    ]
                ]
            ],
            'penyebab' => [
                'image' => 'images/lahan_gambut.jpeg',
                'image_caption' => 'Gambut kering sangat rentan terbakar akibat pembukaan lahan dengan api maupun kelalaian.',
                'sim_partial' => 'sim-firefighting',
                'sim_script' => 'sim-firefighting.js',
                'quiz' => [
                    [
                        'q' => 'Mengapa api di lahan gambut sulit dipadamkan dibanding kebakaran hutan biasa?',
                        'options' => [
                            'Karena bara menjalar tersembunyi di bawah permukaan tanah organik',
                            'Karena api hanya menyala di pucuk pohon tinggi',
                            'Karena air tidak bisa membasahi permukaan gambut'
                        ],
                        'answer' => 0
                    ],
                    [
                        'q' => 'Fenomena iklim apa yang memperparah kekeringan dan risiko karhutla di lahan gambut?',
                        'options' => ['La Nina', 'El Nino', 'Angin Muson Barat'],
                        'answer' => 1
                    ]
                ]
            ],
            'dampak' => [
                'image' => 'images/lahan_gambut.jpeg',
                'image_caption' => 'Asap kebakaran gambut melepaskan partikel PM2.5 dan emisi karbon ke atmosfer.',
                'sim_partial' => 'sim-smoke',
                'sim_script' => 'sim-smoke.js',
                'quiz' => [
                    [
                        'q' => 'Partikel halus berbahaya dalam asap karhutla yang dapat masuk jauh ke paru-paru adalah...',
                        'options' => ['PM2.5', 'Oksigen murni', 'Uap air rawa'],
                        'answer' => 0
                    ],
                    [
                        'q' => 'Nilai ISPU 101–200 termasuk ke dalam kategori kualitas udara...',
                        'options' => ['Baik', 'Sedang', 'Tidak Sehat'],
                        'answer' => 2
                    ]
                ]
            ],
            'regulasi' => [
                'image' => 'images/lahan_gambut.jpeg',
                'image_caption' => 'Restorasi gambut menerapkan pendekatan 3R: Rewetting, Revegetation, dan Revitalization.',
                'sim_partial' => 'sim-subsidence',
                'sim_script' => 'sim-subsidence.js',
                'quiz' => [
                    [
                        'q' => 'Apa kepanjangan dari pendekatan 3R dalam restorasi gambut oleh BRGM?',
                        'options' => [
                            'Reduce, Reuse, Recycle',
                            'Rewetting, Revegetation, Revitalization',
                            'Replanting, Rebuilding, Recovery'
                        ],
                        'answer' => 1
                    ],
                    [
                        'q' => 'Peraturan Pemerintah yang mengatur perlindungan dan pengelolaan ekosistem gambut adalah...',
                        'options' => ['PP No. 71 Tahun 2014 jo. PP No. 57 Tahun 2016', 'PP No. 10 Tahun 2010', 'PP No. 22 Tahun 2021'],
                        'answer' => 0
                    ]
                ]
            ],
            'peran' => [
                'image' => 'images/lahan_gambut.jpeg',
                'image_caption' => 'Paludikultur dan patroli Masyarakat Peduli Api (MPA) menjaga gambut tetap basah dan produktif.',
                'sim_partial' => 'sim-paludi',
                'sim_script' => 'sim-paludi.js',
                'quiz' => [
                    [
                        'q' => 'Apa yang dimaksud dengan budidaya paludikultur?',
                        'options' => [
                            'Mengeringkan rawa untuk ditanami tanaman lahan kering',
                            'Budidaya tanaman asli rawa tanpa mengeringkan gambut',
                            'Pembukaan lahan dengan metode tebang dan bakar terkendali'
                        ],
                        'answer' => 1
                    ],
                    [
                        'q' => 'Siapa garda terdepan di tingkat desa yang bertugas memantau titik panas dan pemadaman dini?',
                        'options' => ['Masyarakat Peduli Api (MPA)', 'Tim SAR Nasional', 'Polisi Kehutanan Pusat'],
                        'answer' => 0
                    ]
                ]
            ],
        ];

        $extra = $subbabExtras[$key] ?? [
            'image' => 'images/lahan_gambut.jpeg',
            'image_caption' => 'Ilustrasi ekosistem lahan gambut.',
            'sim_partial' => 'sim-peat',
            'sim_script' => 'sim-peat.js',
            'quiz' => [],
        ];

        return view('pages.materi-detail', [
            'materiItem' => $materi,
            'allMateri' => $allMateri,
            'currentIndex' => $currentIndex,
            'nextMateri' => $nextMateri,
            'extra' => $extra,
        ]);
    }

    public function simulasi()
    {
        return view('pages.simulasi');
    }

    public function misi()
    {
        return view('pages.misi');
    }

    public function perbandingan()
    {
        return view('pages.perbandingan');
    }

    public function kuis()
    {
        return view('pages.kuis');
    }
}