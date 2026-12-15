<?php

return [

    'guru' => [
        'name' => env('GURU_NAME', 'Guru Jaga Gambut'),
        'email' => env('GURU_EMAIL'),
        'password' => env('GURU_PASSWORD'),
        'kkm' => (int) env('GURU_KKM', 75),
    ],

    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin Jaga Gambut'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    
    'cards' => [
        ['id'=>'sekat','target'=>'zona-kanal','color'=>'#38bdf8','title'=>'Bangun Sekat Kanal','desc'=>'Menahan laju air di saluran drainase agar muka air gambut naik kembali.','exp'=>'Tepat! Sekat kanal memperlambat keluarnya air dari saluran drainase sehingga gambut kembali basah (Rewetting).','icon'=>'<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M4 10h16M4 15h16"/>'],
        ['id'=>'bakar','target'=>'zona-larangan','color'=>'#f97316','title'=>'Bakar Semak Buka Lahan','desc'=>'Membersihkan lahan dengan api di musim kemarau demi biaya murah.','exp'=>'Tepat diblokir! Membakar semak di lahan gambut memicu bara tersembunyi yang menjalar di bawah tanah.','icon'=>'<path d="M12 2c2 4 6 6 6 11a6 6 0 0 1-12 0c0-3 2-5 3-7 0 2 2 3 3 3 0-3 0-5 0-7z"/>'],
        ['id'=>'pltb','target'=>'zona-rawan','color'=>'#34d399','title'=>'Metode PLTB (Tanpa Bakar)','desc'=>'Pencacahan biomassa menjadi kompos organik tanpa memicu bara api.','exp'=>'Benar! Pembukaan Lahan Tanpa Bakar (PLTB) memanfaatkan serasah menjadi kompos tanpa memicu api bawah tanah.','icon'=>'<path d="M12 22V12M12 12C12 7 7 4 3 4c0 5 3 8 9 8zM12 12c0-5 5-8 9-8 0 5-3 8-9 8z"/>'],
        ['id'=>'parit','target'=>'zona-larangan','color'=>'#fbbf24','title'=>'Gali Parit Pengering Baru','desc'=>'Membuat saluran baru untuk menguras air gambut secara berlebihan.','exp'=>'Tepat diblokir! Menggali parit baru mempercepat pengeringan gambut hingga melewati batas kritis -40 cm.','icon'=>'<path d="M3 17h18M6 17l3-9h6l3 9"/>'],
        ['id'=>'tanam','target'=>'zona-bekas','color'=>'#10b981','title'=>'Tanam Belangeran & Purun','desc'=>'Revegetasi dengan spesies asli rawa gambut yang adaptif genangan.','exp'=>'Hebat! Belangeran dan purun adalah tumbuhan asli rawa gambut yang mampu bertahan di tanah asam dan tergenang.','icon'=>'<path d="M7 20h10M12 20V8M12 8c-3 0-5-2-5-5 3 0 5 2 5 5zM12 11c3 0 5-2 5-5-3 0-5 2-5 5z"/>'],
        ['id'=>'puntung','target'=>'zona-larangan','color'=>'#ef4444','title'=>'Buang Puntung Rokok','desc'=>'Membuang bara kecil sembarangan di atas serasah gambut kering.','exp'=>'Tepat diblokir! Puntung rokok yang masih menyala dapat menyulut lapisan gambut kering yang mudah terbakar.','icon'=>'<rect x="2" y="13" width="16" height="4" rx="1"/><path d="M18 13v4M21 9c0 2-1 2-1 4"/>'],
        ['id'=>'timbun','target'=>'zona-kanal','color'=>'#38bdf8','title'=>'Timbun Kanal (Backfilling)','desc'=>'Menutup kanal lama dengan tanah atau material setempat agar air tertahan.','exp'=>'Tepat! Penimbunan kanal menutup jalur pengeluaran air sehingga muka air tanah naik (Rewetting).','icon'=>'<path d="M3 18h18M5 18l4-8 3 4 3-6 4 10"/>'],
        ['id'=>'tebang','target'=>'zona-larangan','color'=>'#fbbf24','title'=>'Tebang Pohon Penaung Gambut','desc'=>'Menebang pohon rawa yang menaungi tanah dan menjaga kelembapan.','exp'=>'Tepat diblokir! Tanpa kanopi, tanah gambut terpapar terik matahari, cepat kering, dan mudah terbakar.','icon'=>'<path d="M4 20l9-9M13 11l4-6 3 3-6 4zM3 21h6"/>'],
        ['id'=>'sumur','target'=>'zona-rawan','color'=>'#34d399','title'=>'Bangun Sumur Bor','desc'=>'Menyediakan sumber air siaga untuk membasahi lahan saat ada titik api kecil.','exp'=>'Benar! Sumur bor adalah sarana pencegahan: air siap dipakai untuk membasahi gambut sebelum api membesar.','icon'=>'<rect x="6" y="3" width="12" height="4" rx="1"/><path d="M12 7v14M8 21h8"/>'],
        ['id'=>'jelutung','target'=>'zona-bekas','color'=>'#10b981','title'=>'Tanam Jelutung Rawa','desc'=>'Menanam pohon rawa bernilai ekonomi (getah) pada lahan yang telah terbakar.','exp'=>'Hebat! Jelutung rawa adalah tanaman asli gambut yang memulihkan tutupan sekaligus memberi penghasilan.','icon'=>'<path d="M12 21V9M12 9a5 5 0 0 0-5-5 5 5 0 0 0 5 5zM12 13a5 5 0 0 1 5-5 5 5 0 0 1-5 5z"/>'],
        ['id'=>'sampah','target'=>'zona-larangan','color'=>'#ef4444','title'=>'Bakar Sampah di Tepi Gambut','desc'=>'Membakar tumpukan sampah di dekat lahan gambut yang sedang kering.','exp'=>'Tepat diblokir! Bara dari pembakaran sampah mudah merambat ke serasah dan gambut kering di sekitarnya.','icon'=>'<path d="M5 7h14M9 7V4h6v3M7 7l1 13h8l1-13"/>'],
        ['id'=>'embung','target'=>'zona-kanal','color'=>'#38bdf8','title'=>'Bangun Embung Penampung','desc'=>'Kolam penampung air hujan untuk menjaga cadangan air di musim kemarau.','exp'=>'Tepat! Embung menyimpan air sehingga cadangan air kawasan tetap ada saat kemarau (mendukung Rewetting).','icon'=>'<path d="M12 3c3 4 6 7 6 11a6 6 0 0 1-12 0c0-4 3-7 6-11z"/>'],
        ['id'=>'mpa','target'=>'zona-rawan','color'=>'#34d399','title'=>'Patroli Masyarakat Peduli Api','desc'=>'Warga desa berpatroli, memantau titik panas, dan memadamkan api sejak dini.','exp'=>'Benar! Patroli Masyarakat Peduli Api (MPA) mendeteksi dan memadamkan api sebelum meluas.','icon'=>'<circle cx="12" cy="8" r="3.5"/><path d="M5 21c0-4 3-6 7-6s7 2 7 6"/>'],
    ],

    
    'quiz' => [
        [
            'q' => '1. Sebuah kawasan gambut mengalami penurunan muka air hingga -65 cm akibat kanal tua. Langkah 3R pertama yang paling mendesak dilakukan adalah...',
            'options' => [
                'Rewetting (pembasahan kembali) dengan membangun sekat kanal agar laju aliran air tertahan',
                'Revegetation (penanaman kembali) dengan bibit pohon rawa agar kanopi cepat menutupi tanah',
                'Revitalization (revitalisasi ekonomi) dengan membuka kolam ikan di saluran kanal yang sudah kering',
                'Rewetting (pembasahan kembali) dengan memperdalam saluran kanal agar air sungai mengalir lebih cepat',
                'Remediasi permukaan dengan mencacah lapisan gambut kering menjadi kompos sebelum musim hujan',
            ],
            'answer' => 0,
            'exp' => 'Rewetting adalah fondasi utama restorasi gambut. Tanpa menaikkan Tinggi Muka Air di atas -40 cm, bibit tanaman baru akan mati kekeringan dan rawan terbakar lagi.',
        ],
        [
            'q' => '2. Setelah gambut kembali basah, jenis tanaman apa yang paling tepat dipilih untuk tahap Revegetation?',
            'options' => [
                'Tanaman keras dataran tinggi berakar tunggang dalam agar mampu menembus lapisan gambut',
                'Spesies asli rawa gambut yang adaptif genangan dan tanah asam, seperti Belangeran, Jelutung Rawa, dan Purun',
                'Tanaman budidaya semusim bernilai ekonomi tinggi yang membutuhkan lahan kering dan gembur',
                'Spesies rawa gambut yang membutuhkan pengeringan berkala di bawah -50 cm untuk pertumbuhan akar',
                'Tanaman penutup tanah non-endemik yang menyerap air tanah secara maksimal agar rawa tidak tergenang',
            ],
            'answer' => 1,
            'exp' => 'Spesies endemik rawa gambut memiliki adaptasi akar terhadap kondisi tergenang dan tingkat keasaman tinggi.',
        ],
        [
            'q' => '3. Bagaimana wujud nyata tahap Revitalization (Revitalisasi Ekonomi) agar masyarakat tidak lagi membuka lahan dengan cara membakar?',
            'options' => [
                'Mengalihkan warga ke usaha pertanian lahan kering intensif dengan sistem drainase terkendali',
                'Mengembangkan budidaya ramah gambut tanpa pengeringan, seperti perikanan rawa, madu kelulut, dan anyaman purun (paludikultur)',
                'Membatasi seluruh aktivitas ekonomi warga di sekitar gambut dan menggantinya dengan bantuan tunai tahunan',
                'Mendorong budidaya paludikultur berbasis tanaman air sekaligus memperluas parit agar akses panen lebih cepat',
                'Mengganti pembukaan lahan secara bakar dengan penanaman monokultur cepat panen di atas gambut yang dikeringkan',
            ],
            'answer' => 1,
            'exp' => 'Revitalization memastikan masyarakat sekitar gambut memperoleh penghasilan berkelanjutan dari komoditas ramah air tanpa perlu membakar lahan.',
        ],
        [
            'q' => '4. Berapa batas kritis Tinggi Muka Air (TMA) gambut yang menandakan lahan mulai rentan terbakar?',
            'options' => [
                '-25 cm di bawah permukaan tanah',
                '-40 cm di bawah permukaan tanah',
                '-50 cm di bawah permukaan tanah',
                '-60 cm di bawah permukaan tanah',
                '-30 cm di bawah permukaan tanah',
            ],
            'answer' => 1,
            'exp' => 'Penurunan TMA hingga lebih dari 40 cm di bawah permukaan membuat lapisan atas gambut kering dan mudah menyala.',
        ],
        [
            'q' => '5. Mengapa kebakaran gambut sangat sulit dipadamkan?',
            'options' => [
                'Api menjalar tersembunyi di bawah permukaan (smoldering) pada lapisan organik tebal sehingga sulit dijangkau air permukaan',
                'Api membakar lapisan mineral di bawah gambut yang bersuhu jauh lebih tinggi daripada api di permukaan',
                'Lapisan gambut basah bersifat kedap air sejak awal sehingga penyemprotan air hanya menguap di permukaan',
                'Angin rawa mendorong api tajuk melompat sangat cepat antar-pucuk pohon meskipun tanahnya tetap basah',
                'Bara hanya aktif saat siang hari lalu padam total pada malam hari sehingga titik api sulit dipetakan',
            ],
            'answer' => 0,
            'exp' => 'Bara menjalar tersembunyi di dalam lapisan gambut, bisa bertahan berminggu-minggu, dan muncul kembali ke permukaan walau api di atas tampak padam.',
        ],
        [
            'q' => '6. Apa kepanjangan dari PLTB dalam pencegahan karhutla?',
            'options' => [
                'Pengelolaan Lahan Tanpa Bakar',
                'Penataan Lahan Terpadu Berkelanjutan',
                'Pembukaan Lahan Tanpa Bakar',
                'Pemulihan Lahan Terbakar Bersama',
                'Pembukaan Lahan Terpadu Basah',
            ],
            'answer' => 2,
            'exp' => 'PLTB adalah cara menyiapkan lahan tanpa api, misalnya dengan mencacah dan mengomposkan biomassa.',
        ],
        [
            'q' => '7. Apa fungsi utama sekat kanal pada lahan gambut?',
            'options' => [
                'Mengalirkan air berlebih dari lahan gambut ke sungai utama agar permukaan tanah tidak tergenang',
                'Menahan laju keluarnya air di saluran drainase agar muka air tanah gambut naik dan tetap basah',
                'Menyaring partikel abu dan karbon dari air kanal sebelum digunakan untuk mengairi lahan kering',
                'Mempercepat penurunan Tinggi Muka Air (TMA) hingga di bawah -40 cm agar akar tanaman lebih mudah bernapas',
                'Menampung air limbah perkebunan di dalam kanal sekaligus mencegah rembesan air hujan masuk ke kubah gambut',
            ],
            'answer' => 1,
            'exp' => 'Sekat kanal memperlambat aliran air keluar sehingga air meresap kembali dan gambut tetap basah.',
        ],
        [
            'q' => '8. Indeks Standar Pencemar Udara (ISPU) bernilai 150 termasuk kategori...',
            'options' => [
                'Baik',
                'Sedang',
                'Tidak Sehat',
                'Sangat Tidak Sehat',
                'Berbahaya',
            ],
            'answer' => 2,
            'exp' => 'ISPU 101-200 dikategorikan Tidak Sehat. Kelompok sensitif seperti anak-anak, lansia, dan penderita asma perlu mengurangi aktivitas di luar ruangan.',
        ],
        [
            'q' => '9. Gas rumah kaca utama yang dilepaskan saat gambut terbakar adalah...',
            'options' => [
                'Nitrogen oksida (N2O) dan uap amonia (NH3)',
                'Karbon dioksida (CO2) dan metana (CH4)',
                'Karbon monoksida (CO) dan sulfur dioksida (SO2)',
                'Ozon troposfer (O3) dan nitrogen dioksida (NO2)',
                'Karbon dioksida (CO2) dan gas mulia argon (Ar)',
            ],
            'answer' => 1,
            'exp' => 'Karbon yang tersimpan ratusan hingga ribuan tahun terlepas ke atmosfer sebagai CO2 dan CH4 sehingga mempercepat pemanasan global.',
        ],
        [
            'q' => '10. Siapakah Masyarakat Peduli Api (MPA)?',
            'options' => [
                'Satuan petugas khusus dari kementerian pusat yang hanya diterjunkan saat kebakaran berstatus bencana nasional',
                'Tim gabungan perusahaan perkebunan yang bertugas membangun kanal drainase dan mengolah limbah biomassa',
                'Kelompok warga desa terlatih yang membantu pencegahan, pemantauan titik panas, dan pemadaman awal karhutla',
                'Lembaga peneliti independen yang bertugas memetakan kedalaman kubah gambut dan menyusun regulasi daerah',
                'Komunitas relawan perkotaan yang berfokus pada kampanye donasi masker dan logistik pascabencana asap',
            ],
            'answer' => 2,
            'exp' => 'MPA adalah garda terdepan desa karena berada paling dekat dengan lokasi api dan dapat bertindak cepat.',
        ],
    ],

    
    'materi' => [
        [
            'key' => 'gambut',
            'title' => 'Apa Itu Gambut?',
            'intro' => 'Gambut adalah tanah organik yang terbentuk dari sisa tumbuhan yang tertimbun dan tidak membusuk sempurna karena kondisi tergenang air.',
            'sim_partial' => 'sim-peat',
            'sim_script' => 'sim-peat.js',
            'points' => [
                ['Proses Pembentukan', 'Sisa daun, ranting, dan akar menumpuk di rawa. Karena kekurangan oksigen akibat genangan air, pembusukan berjalan sangat lambat sehingga bahan organik menumpuk selama ribuan tahun dengan laju pertambahan hanya beberapa milimeter per tahun.'],
                ['Ciri-ciri Fisik', 'Gambut berwarna cokelat tua hingga hitam, bersifat asam, miskin hara mineral, dan sangat ringan. Lapisan gambut umumnya didefinisikan sebagai tanah organik dengan ketebalan sekitar 50 cm atau lebih.'],
                ['Mengapa Sulit Pulih', 'Karena terbentuk sangat lambat, gambut yang terbakar atau menyusut tidak dapat tergantikan dalam waktu singkat. Kerusakan gambut praktis bersifat tidak dapat dipulihkan dalam skala hidup manusia.'],
            ],
        ],
        [
            'key' => 'hidrologi',
            'title' => 'Hidrologi & TMA',
            'intro' => 'Air adalah kunci keselamatan gambut. Tinggi Muka Air (TMA) menentukan apakah gambut berfungsi sebagai spons atau berubah menjadi bahan bakar.',
            'sim_partial' => 'sim-hydro',
            'sim_script' => 'sim-hydro.js',
            'points' => [
                ['Gambut Sebagai Spons', 'Pori-pori gambut mampu menyimpan air dalam jumlah sangat besar, berkali-kali lipat dari beratnya sendiri. Fungsi ini membantu menahan banjir saat hujan dan melepas air perlahan saat kemarau.'],
                ['Batas Kritis -40 cm', 'Bila TMA turun lebih dari 40 cm di bawah permukaan, lapisan atas gambut mengering dan kehilangan kemampuan menyerap air kembali (kering tak balik). Pada kondisi ini percikan api kecil saja dapat memicu bara.'],
                ['Peran Kanal Drainase', 'Kanal yang dibuat untuk mengeringkan lahan bekerja seperti lubang di bak mandi: air gambut terus mengalir keluar. Itulah sebabnya sekat kanal menjadi langkah utama pembasahan kembali.'],
            ],
        ],
        [
            'key' => 'penyebab',
            'title' => 'Penyebab Karhutla',
            'intro' => 'Hampir seluruh kebakaran lahan gambut berkaitan dengan aktivitas manusia, diperparah oleh kondisi gambut yang sudah kering.',
            'sim_partial' => 'sim-firefighting',
            'sim_script' => 'sim-firefighting.js',
            'points' => [
                ['Pembukaan Lahan dengan Api', 'Membakar semak untuk membuka lahan terasa murah dan cepat, tetapi di lahan gambut api tidak berhenti di permukaan. Bara menjalar tersembunyi di bawah tanah (smoldering) dan sulit dikendalikan.'],
                ['Drainase Berlebihan', 'Pembuatan parit dan kanal yang tidak terkendali menurunkan TMA sehingga gambut menjadi kering dan siap terbakar bahkan oleh sumber api kecil.'],
                ['Kelalaian & Cuaca Ekstrem', 'Puntung rokok, api unggun, atau pembakaran sampah dapat menjadi pemicu. Musim kemarau panjang dan fenomena iklim seperti El Nino memperbesar peluang kebakaran meluas.'],
            ],
        ],
        [
            'key' => 'dampak',
            'title' => 'Dampak & ISPU',
            'intro' => 'Kebakaran gambut menghasilkan asap pekat yang dampaknya melintasi wilayah, bahkan batas negara.',
            'sim_partial' => 'sim-smoke',
            'sim_script' => 'sim-smoke.js',
            'points' => [
                ['Kesehatan', 'Asap mengandung partikel halus PM2.5 yang dapat masuk jauh ke paru-paru dan memicu ISPA, iritasi mata, serta memperburuk asma. Kelompok paling rentan adalah bayi, anak-anak, lansia, dan ibu hamil.'],
                ['Membaca ISPU', 'Kategori ISPU: 0-50 Baik, 51-100 Sedang, 101-200 Tidak Sehat, 201-300 Sangat Tidak Sehat, dan 301 ke atas Berbahaya. Semakin tinggi angkanya, semakin perlu membatasi aktivitas luar ruangan dan memakai masker yang sesuai.'],
                ['Lingkungan & Ekonomi', 'Asap melumpuhkan transportasi, menutup sekolah, dan mengganggu usaha warga. Di sisi lain, karbon (CO2 dan CH4) yang terlepas mempercepat perubahan iklim dan satwa rawa kehilangan habitatnya.'],
            ],
        ],
        [
            'key' => 'regulasi',
            'title' => 'Regulasi & Kelembagaan',
            'intro' => 'Perlindungan gambut didukung aturan hukum dan lembaga khusus yang menangani restorasi.',
            'sim_partial' => 'sim-subsidence',
            'sim_script' => 'sim-subsidence.js',
            'points' => [
                ['Aturan Perlindungan', 'Pengelolaan ekosistem gambut diatur antara lain dalam PP Nomor 71 Tahun 2014 yang diubah dengan PP Nomor 57 Tahun 2016. Aturan ini memuat kriteria kerusakan gambut, termasuk TMA yang lebih dari 40 cm di bawah permukaan dan risiko subsiden permanen.'],
                ['Larangan Membakar', 'Pembukaan lahan dengan cara membakar dilarang dan dapat dikenai sanksi pidana serta perdata berdasarkan undang-undang perlindungan dan pengelolaan lingkungan hidup serta undang-undang kehutanan dan perkebunan.'],
                ['Lembaga Restorasi', 'Restorasi gambut dikoordinasikan oleh Badan Restorasi Gambut dan Mangrove (BRGM) bersama kementerian, pemerintah daerah, dan masyarakat dengan pendekatan 3R: Rewetting, Revegetation, Revitalization.'],
            ],
        ],
        [
            'key' => 'peran',
            'title' => 'Peran Masyarakat',
            'intro' => 'Keberhasilan menjaga gambut sangat bergantung pada warga yang tinggal paling dekat dengan lahan.',
            'sim_partial' => 'sim-paludi',
            'sim_script' => 'sim-paludi.js',
            'points' => [
                ['Masyarakat Peduli Api', 'MPA memantau titik panas, berpatroli, dan melakukan pemadaman awal. Deteksi dini membuat api kecil tidak sempat menjadi bencana besar.'],
                ['Paludikultur', 'Paludikultur adalah budidaya tanaman rawa tanpa mengeringkan gambut, misalnya purun untuk anyaman, jelutung rawa, sagu, gelam, perikanan rawa, dan madu kelulut. Cara ini menjaga gambut tetap basah sambil memberi penghasilan.'],
                ['Langkah Sehari-hari', 'Jangan membuang puntung rokok sembarangan, tidak membakar sampah, melaporkan titik api kepada aparat desa atau BPBD, dan ikut menjaga sekat kanal di lingkungan sekitar.'],
            ],
        ],
    ],

    
    'subbab_quizzes' => [
        'gambut' => [
            [
                'q' => 'Mengapa sisa tumbuhan di lahan gambut tidak membusuk secara sempurna?',
                'options' => [
                    'Karena suhu udara di daerah rawa terlalu tinggi sepanjang tahun',
                    'Karena kondisi tergenang air membuat tanah kekurangan oksigen (anaerob)',
                    'Karena tanah gambut mengandung mineral logam yang sangat padat',
                    'Karena mikroorganisme pengurai tidak dapat hidup di dekat pepohonan',
                ],
                'answer' => 1,
                'exp' => 'Genangan air di rawa menghambat masuknya oksigen sehingga penguraian bahan organik berlangsung sangat lambat.',
            ],
            [
                'q' => 'Berapa ketebalan minimal lapisan bahan organik yang umumnya didefinisikan sebagai tanah gambut?',
                'options' => [
                    '10 cm atau lebih',
                    '25 cm atau lebih',
                    '50 cm atau lebih',
                    '150 cm atau lebih',
                ],
                'answer' => 2,
                'exp' => 'Tanah diklasifikasikan sebagai gambut apabila ketebalan lapisan organiknya mencapai 50 cm atau lebih.',
            ],
            [
                'q' => 'Manakah pernyataan yang paling tepat menggambarkan ciri fisik tanah gambut?',
                'options' => [
                    'Berwarna cokelat tua hingga hitam, bersifat asam, ringan, dan miskin hara mineral',
                    'Berwarna kuning pucat, bersifat basa kuat, berat, dan kaya pasir kuarsa',
                    'Bertekstur liat padat yang kedap air seperti tanah lempung sungai',
                    'Terbentuk dari pelapukan batuan vulkanik dalam hitungan beberapa bulan',
                ],
                'answer' => 0,
                'exp' => 'Gambut tersusun dari sisa tumbuhan sehingga berwarna gelap, ringan, asam, dan miskin mineral.',
            ],
            [
                'q' => 'Mengapa lahan gambut yang rusak atau terbakar sangat sulit pulih dalam waktu singkat?',
                'options' => [
                    'Karena bibit pohon rawa hanya tumbuh di pegunungan tinggi',
                    'Karena laju pembentukan lapisan gambut hanya beberapa milimeter per tahun dan butuh ribuan tahun',
                    'Karena air hujan langsung melarutkan seluruh lapisan tanah mineral dasar',
                    'Karena gambut hanya bisa terbentuk kembali dengan bantuan pupuk kimia',
                ],
                'answer' => 1,
                'exp' => 'Akumulasi gambut berlangsung ribuan tahun dengan laju beberapa milimeter per tahun, sehingga kerusakannya sulit pulih dalam skala hidup manusia.',
            ],
            [
                'q' => 'Peran penting lapisan gambut yang terbentuk ribuan tahun terhadap iklim bumi adalah...',
                'options' => [
                    'Mempercepat pelepasan gas metana secara alami setiap hari',
                    'Menyerap panas matahari untuk mengeringkan sungai di sekitarnya',
                    'Menyimpan dan mengunci cadangan karbon dalam jumlah sangat besar di dalam tanah',
                    'Mengubah tanah organik menjadi batu bara muda dalam beberapa tahun',
                ],
                'answer' => 2,
                'exp' => 'Karena bahan organik tidak terurai sempurna, karbon dari tumbuhan terkunci di dalam lapisan gambut selama ribuan tahun.',
            ],
        ],
        'hidrologi' => [
            [
                'q' => 'Mengapa lahan gambut alami sering disebut berfungsi seperti spons raksasa?',
                'options' => [
                    'Karena mampu menyerap air hujan dalam jumlah besar dan melepasnya perlahan saat kemarau',
                    'Karena permukaannya keras dan menolak masuknya air hujan ke dalam tanah',
                    'Karena dapat menyerap asap kebakaran hutan dari wilayah lain',
                    'Karena air di dalam gambut langsung menguap habis setiap siang hari',
                ],
                'answer' => 0,
                'exp' => 'Pori-pori gambut mampu menyimpan air berkali-kali lipat dari beratnya sendiri sehingga menahan banjir dan menjaga cadangan air.',
            ],
            [
                'q' => 'Berapa batas kritis Tinggi Muka Air (TMA) gambut yang menandakan lahan mulai rentan terbakar?',
                'options' => [
                    'Lebih dalam dari -10 cm di bawah permukaan tanah',
                    'Lebih dalam dari -20 cm di bawah permukaan tanah',
                    'Lebih dalam dari -40 cm di bawah permukaan tanah',
                    'Tepat berada di permukaan tanah (0 cm)',
                ],
                'answer' => 2,
                'exp' => 'Ketika TMA turun lebih dari 40 cm di bawah permukaan, lapisan atas gambut mengering dan mudah menyala jika terkena percikan api.',
            ],
            [
                'q' => 'Apa yang terjadi pada tanah gambut ketika mengalami kekeringan ekstrem dalam waktu lama?',
                'options' => [
                    'Gambut menjadi semakin subur dan mudah menyerap air kembali',
                    'Gambut mengalami sifat kering tak balik (irreversible drying) sehingga sulit menyerap air lagi',
                    'Gambut berubah menjadi tanah mineral liat yang tahan api',
                    'Lapisan gambut otomatis menebal untuk melindungi akar pohon',
                ],
                'answer' => 1,
                'exp' => 'Gambut yang telanjur kering melewati batas kritis akan kehilangan kemampuan menyerap air kembali dan berubah menjadi bahan bakar.',
            ],
            [
                'q' => 'Apa dampak keberadaan kanal drainase yang dibiarkan terbuka tanpa sekat pada lahan gambut?',
                'options' => [
                    'Menjaga kubah gambut tetap jenuh air sepanjang musim kemarau',
                    'Menguras air tanah gambut keluar terus-menerus seperti lubang di bak mandi',
                    'Mencegah terjadinya banjir di sungai hilir saat curah hujan ekstrem',
                    'Menahan penguapan air permukaan saat cuaca panas',
                ],
                'answer' => 1,
                'exp' => 'Kanal tanpa sekat terus mengalirkan air keluar dari pori-pori gambut sehingga TMA merosot dan lahan mengering.',
            ],
            [
                'q' => 'Jika tutupan hutan di atas kubah gambut berkurang drastis saat curah hujan tinggi, risiko apa yang meningkat di hilir?',
                'options' => [
                    'Risiko banjir karena daya serap spons gambut menurun dan limpasan air langsung mengalir ke sungai',
                    'Risiko pembekuan air sungai akibat naiknya cadangan air tanah',
                    'Penurunan debit sungai hilir hingga kering total saat hujan lebat',
                    'Pembentukan kubah gambut baru secara instan dalam satu musim hujan',
                ],
                'answer' => 0,
                'exp' => 'Tanpa tutupan hutan kubah gambut, kapasitas serap air berkurang sehingga limpasan hujan cepat meluap ke sungai hilir.',
            ],
        ],
        'penyebab' => [
            [
                'q' => 'Apa faktor pemicu utama hampir seluruh kejadian kebakaran lahan gambut?',
                'options' => [
                    'Aktivitas gunung berapi bawah laut di dekat muara sungai',
                    'Aktivitas manusia seperti pembukaan lahan dengan api, drainase berlebihan, dan kelalaian',
                    'Gesekan alami daun basah pada musim hujan lebat',
                    'Kenaikan muka air tanah yang terlalu tinggi di atas permukaan',
                ],
                'answer' => 1,
                'exp' => 'Sebagian besar karhutla gambut dipicu aktivitas manusia yang membakar atau mengeringkan lahan sehingga rentan tersulut api.',
            ],
            [
                'q' => 'Mengapa kebakaran di lahan gambut jauh lebih sulit dipadamkan dibandingkan kebakaran semak biasa?',
                'options' => [
                    'Karena api hanya membakar pucuk daun tertinggi yang sulit dijangkau',
                    'Karena bara api menjalar tersembunyi di bawah permukaan tanah organik (smoldering)',
                    'Karena air tidak boleh disemprotkan ke lahan rawa',
                    'Karena api di gambut hanya menyala selama lima menit lalu hilang',
                ],
                'answer' => 1,
                'exp' => 'Bara gambut menjalar di dalam lapisan organik bawah tanah (smoldering) sehingga sering muncul lagi meski api permukaan padam.',
            ],
            [
                'q' => 'Manakah kelalaian sehari-hari yang berpotensi memicu kebakaran saat lahan gambut sedang kering?',
                'options' => [
                    'Memasang sekat kanal di saluran air desa',
                    'Membuang puntung rokok menyala atau membakar sampah di tepi lahan gambut',
                    'Menanam bibit purun tikus di sekitar rawa yang tergenang',
                    'Menyiram serasah kebun dengan air sumur bor',
                ],
                'answer' => 1,
                'exp' => 'Gambut yang kering sangat sensitif terhadap percikan kecil seperti puntung rokok, api unggun, maupun bara pembakaran sampah.',
            ],
            [
                'q' => 'Fenomena iklim global manakah yang memicu kemarau panjang dan memperbesar risiko meluasnya karhutla gambut?',
                'options' => [
                    'La Nina',
                    'El Nino',
                    'Angin Darat',
                    'Pasang Purnama',
                ],
                'answer' => 1,
                'exp' => 'El Nino mengurangi curah hujan dan memperpanjang musim kemarau sehingga lahan gambut cepat mengering dan rawan terbakar.',
            ],
            [
                'q' => 'Dalam kesiapsiagaan pemadaman dini karhutla gambut, mengapa keberadaan sumur bor dan embung sangat penting?',
                'options' => [
                    'Untuk mengeringkan lapisan tanah gambut sebelum ditanami',
                    'Untuk menyediakan pasokan air dalam jumlah besar di dekat lokasi guna membanjiri bara bawah tanah',
                    'Untuk mengalirkan air rawa secepat mungkin menuju laut',
                    'Untuk menggantikan fungsi menara pantau api di desa',
                ],
                'answer' => 1,
                'exp' => 'Pemadaman gambut membutuhkan air dalam volume besar untuk membasahi dan membanjiri lapisan bara di bawah permukaan.',
            ],
        ],
        'dampak' => [
            [
                'q' => 'Partikel halus berbahaya dalam kabut asap karhutla yang dapat masuk jauh ke dalam paru-paru adalah...',
                'options' => [
                    'Partikel PM2.5',
                    'Uap air murni',
                    'Oksigen terlarut',
                    'Gas nitrogen murni',
                ],
                'answer' => 0,
                'exp' => 'PM2.5 berukuran sangat kecil sehingga mampu menembus saluran pernapasan bagian dalam dan memicu ISPA serta memperburuk asma.',
            ],
            [
                'q' => 'Jika nilai Indeks Standar Pencemar Udara (ISPU) berada pada rentang 101–200, kualitas udara termasuk kategori...',
                'options' => [
                    'Baik',
                    'Sedang',
                    'Tidak Sehat',
                    'Berbahaya',
                ],
                'answer' => 2,
                'exp' => 'Kategori ISPU 101–200 adalah Tidak Sehat; warga terutama kelompok sensitif disarankan mengurangi aktivitas luar ruangan.',
            ],
            [
                'q' => 'Pada rentang nilai berapakah ISPU dikategorikan sebagai "Berbahaya" bagi seluruh masyarakat?',
                'options' => [
                    '51 – 100',
                    '101 – 200',
                    '201 – 300',
                    '301 ke atas',
                ],
                'answer' => 3,
                'exp' => 'Skala ISPU: 0–50 Baik, 51–100 Sedang, 101–200 Tidak Sehat, 201–300 Sangat Tidak Sehat, dan 301 ke atas Berbahaya.',
            ],
            [
                'q' => 'Siapakah kelompok masyarakat yang paling rentan terdampak gangguan pernapasan akibat kabut asap gambut?',
                'options' => [
                    'Hanya pekerja konstruksi di pusat kota besar',
                    'Bayi, anak-anak, lansia, ibu hamil, dan penderita asma',
                    'Pendaki gunung di ketinggian di atas 3.000 meter',
                    'Nelayan yang berlayar jauh di samudra lepas',
                ],
                'answer' => 1,
                'exp' => 'Bayi, anak-anak, lansia, ibu hamil, serta penderita gangguan pernapasan paling rentan terhadap paparan asap karhutla.',
            ],
            [
                'q' => 'Selain mengganggu kesehatan dan transportasi, apa dampak kebakaran gambut terhadap iklim dan satwa?',
                'options' => [
                    'Menambah cadangan karbon tanah dan memperluas habitat orangutan',
                    'Melepaskan gas rumah kaca (CO2 dan CH4) serta merusak habitat satwa rawa',
                    'Menurunkan suhu rata-rata bumi secara drastis',
                    'Menjadikan air sungai lebih jernih dan kaya oksigen',
                ],
                'answer' => 1,
                'exp' => 'Kebakaran melepaskan karbon tersimpan sebagai CO2 dan CH4 ke atmosfer sekaligus menghancurkan habitat alami satwa rawa.',
            ],
        ],
        'regulasi' => [
            [
                'q' => 'Peraturan Pemerintah manakah yang secara khusus mengatur perlindungan dan pengelolaan ekosistem gambut di Indonesia?',
                'options' => [
                    'PP Nomor 71 Tahun 2014 jo. PP Nomor 57 Tahun 2016',
                    'PP Nomor 1 Tahun 1990 tentang Lalu Lintas Jalan',
                    'PP Nomor 45 Tahun 2005 tentang Pelayaran Nasional',
                    'PP Nomor 12 Tahun 2020 tentang Pajak Kendaraan',
                ],
                'answer' => 0,
                'exp' => 'PP No. 71 Tahun 2014 yang diubah dengan PP No. 57 Tahun 2016 menjadi payung hukum utama perlindungan dan pengelolaan ekosistem gambut.',
            ],
            [
                'q' => 'Berdasarkan kriteria kerusakan ekosistem gambut dalam regulasi, lahan dinyatakan rusak jika TMA turun lebih dari...',
                'options' => [
                    '10 cm di bawah permukaan tanah',
                    '25 cm di bawah permukaan tanah',
                    '40 cm di bawah permukaan tanah',
                    '100 cm di bawah permukaan tanah',
                ],
                'answer' => 2,
                'exp' => 'Kriteria kerusakan gambut antara lain menetapkan batas kritis Tinggi Muka Air tanah lebih dari 40 cm di bawah permukaan.',
            ],
            [
                'q' => 'Lembaga khusus yang mengoordinasikan restorasi gambut bersama kementerian, pemda, dan masyarakat adalah...',
                'options' => [
                    'Badan Meteorologi, Klimatologi, dan Geofisika (BMKG)',
                    'Badan Restorasi Gambut dan Mangrove (BRGM)',
                    'Badan Pengawas Obat dan Makanan (BPOM)',
                    'Lembaga Penerbangan dan Antariksa Nasional (LAPAN)',
                ],
                'answer' => 1,
                'exp' => 'BRGM bertugas mengoordinasikan dan memfasilitasi restorasi ekosistem gambut dan mangrove di Indonesia.',
            ],
            [
                'q' => 'Apa kepanjangan pendekatan restorasi gambut 3R yang diterapkan di Indonesia?',
                'options' => [
                    'Reduce, Reuse, Recycle',
                    'Rewetting, Revegetation, Revitalization',
                    'Repair, Rebuild, Relocate',
                    'Response, Rescue, Recovery',
                ],
                'answer' => 1,
                'exp' => 'Pendekatan 3R terdiri dari Rewetting (pembasahan kembali), Revegetation (penanaman kembali), dan Revitalization (revitalisasi ekonomi).',
            ],
            [
                'q' => 'Mengapa pengeringan gambut lewat kanal dalam yang memicu subsiden menjadi ancaman jangka panjang yang diatur regulasi?',
                'options' => [
                    'Karena penurunan permukaan tanah akibat oksidasi bersifat permanen dan memicu banjir berkepanjangan',
                    'Karena tanah gambut akan otomatis naik kembali setinggi semula setelah satu minggu hujan',
                    'Karena subsiden membuat lapisan gambut berubah menjadi batu granit yang subur',
                    'Karena subsiden hanya terjadi di daerah pegunungan berbatu',
                ],
                'answer' => 0,
                'exp' => 'Subsiden menyebabkan permukaan gambut amblas secara permanen sehingga pada musim hujan wilayah tersebut rawan tergenang banjir permanen.',
            ],
        ],
        'peran' => [
            [
                'q' => 'Apa peran utama Masyarakat Peduli Api (MPA) di tingkat desa?',
                'options' => [
                    'Membuat saluran parit baru untuk mengeringkan rawa desa',
                    'Berpatroli, memantau titik panas, dan melakukan pemadaman awal agar api tidak meluas',
                    'Menebang pohon penaung rawa untuk dijadikan kayu bakar',
                    'Membuka lahan pertanian dengan pembakaran terkendali di musim kemarau',
                ],
                'answer' => 1,
                'exp' => 'MPA adalah garda terdepan warga desa yang melakukan patroli pencegahan, deteksi dini titik panas, dan pemadaman awal.',
            ],
            [
                'q' => 'Apa yang dimaksud dengan praktik budidaya paludikultur di lahan gambut?',
                'options' => [
                    'Budidaya tanaman rawa yang tetap menjaga gambut basah tanpa pengeringan',
                    'Sistem pertanian lahan kering dengan menggali kanal sedalam mungkin',
                    'Penyiapan lahan cepat dengan metode tebang dan bakar',
                    'Penanaman tanaman semusim pegunungan di atas gambut kering',
                ],
                'answer' => 0,
                'exp' => 'Paludikultur memanfaatkan komoditas adaptif rawa sehingga lahan tetap basah, bebas api, dan tetap menghasilkan pendapatan.',
            ],
            [
                'q' => 'Manakah pilihan komoditas yang tepat dikembangkan melalui metode paludikultur ramah gambut?',
                'options' => [
                    'Sagu rawa, purun tikus, jelutung rawa, dan madu kelulut',
                    'Gandum dataran tinggi dan apel pegunungan',
                    'Kaktus gurun dan tanaman monokultur drainase dalam',
                    'Tembakau lahan kering dan kentang dataran tinggi',
                ],
                'answer' => 0,
                'exp' => 'Sagu, purun, jelutung rawa, gelam, perikanan rawa, dan madu kelulut merupakan contoh usaha ramah gambut tanpa pengeringan.',
            ],
            [
                'q' => 'Langkah sederhana apa yang bisa dilakukan warga sehari-hari untuk ikut menjaga ekosistem gambut?',
                'options' => [
                    'Membakar sampah daun kering di pinggir lahan gambut saat sore hari',
                    'Tidak membuang puntung rokok sembarangan, tidak membakar sampah, dan menjaga sekat kanal',
                    'Membuka sumbatan sekat kanal agar air rawa cepat surut ke sungai',
                    'Membiarkan titik asap kecil tanpa melapor ke aparat desa atau BPBD',
                ],
                'answer' => 1,
                'exp' => 'Kebiasaan tidak membakar sampah, tidak membuang puntung rokok, melapor cepat, dan merawat sekat kanal mencegah karhutla sejak dini.',
            ],
            [
                'q' => 'Mengapa penguatan ekonomi warga melalui paludikultur penting bagi keberhasilan pelestarian gambut?',
                'options' => [
                    'Karena melarang seluruh warga untuk bekerja di sekitar wilayah desa',
                    'Karena warga memperoleh penghasilan berkelanjutan tanpa perlu mengeringkan atau membakar lahan',
                    'Karena hasilnya baru bisa dirasakan setelah 500 tahun',
                    'Karena mewajibkan penggalian parit baru di setiap lahan warga',
                ],
                'answer' => 1,
                'exp' => 'Ketika ekonomi desa tumbuh dari komoditas ramah air, masyarakat tidak perlu lagi membuka lahan dengan cara membakar.',
            ],
        ],
    ],

    
    'evaluasi_quiz' => [
        [
            'bab' => 'Bab 1 • Apa Itu Gambut?',
            'q' => '1. Tanah gambut terbentuk dari penumpukan sisa tumbuhan di rawa yang tidak membusuk sempurna karena...',
            'options' => [
                'Lahan selalu tergenang air sehingga kekurangan oksigen untuk proses pembusukan',
                'Suhu permukaan tanah rawa selalu membeku sepanjang tahun',
                'Lapisan mineral pasir menekan daun sehingga berubah menjadi batu',
                'Tumbuhan rawa tidak mengandung unsur karbon sama sekali',
            ],
            'answer' => 0,
            'exp' => 'Kondisi tergenang air (anaerob) memperlambat kerja mikroba pengurai sehingga bahan organik menumpuk ribuan tahun menjadi gambut.',
        ],
        [
            'bab' => 'Bab 1 • Apa Itu Gambut?',
            'q' => '2. Lapisan tanah organik baru umumnya didefinisikan sebagai tanah gambut apabila memiliki ketebalan minimal sekitar...',
            'options' => [
                '15 cm dengan warna putih keabuan',
                '50 cm atau lebih dengan warna cokelat tua hingga hitam dan bersifat asam',
                '20 cm dengan kandungan mineral lempung tinggi',
                '5 cm di atas tanah berpasir kering',
            ],
            'answer' => 1,
            'exp' => 'Gambut memiliki ciri berwarna cokelat tua hingga hitam, ringan, asam, dan ketebalan lapisan organik minimal sekitar 50 cm.',
        ],
        [
            'bab' => 'Bab 2 • Hidrologi & TMA',
            'q' => '3. Mengapa Tinggi Muka Air (TMA) di bawah -40 cm disebut sebagai batas kritis pada lahan gambut?',
            'options' => [
                'Karena pada kedalaman tersebut ikan rawa bertelur paling banyak',
                'Karena lapisan atas gambut mulai mengering, kehilangan daya serap air, dan mudah terbakar',
                'Karena air gambut otomatis berubah menjadi air tawar jernih',
                'Karena akar pohon rawa tidak dapat tumbuh jika air lebih dangkal dari -40 cm',
            ],
            'answer' => 1,
            'exp' => 'Saat TMA turun lebih dari 40 cm di bawah permukaan, gambut mengering dan dapat mengalami kering tak balik sehingga rawan terbakar.',
        ],
        [
            'bab' => 'Bab 2 • Hidrologi & TMA',
            'q' => '4. Apa fungsi utama pembangunan sekat kanal pada saluran drainase gambut?',
            'options' => [
                'Mempercepat pengeringan rawa agar siap ditanami tanaman lahan kering',
                'Menahan laju keluarnya air agar TMA naik kembali dan gambut tetap basah seperti spons',
                'Mengalirkan air hujan langsung menuju sungai hilir agar cepat surut',
                'Menggali dasar kanal lebih dalam hingga mencapai tanah mineral',
            ],
            'answer' => 1,
            'exp' => 'Sekat kanal menutup aliran keluarnya air dari pori-pori gambut sehingga air tertahan dan membasahi kembali lahan.',
        ],
        [
            'bab' => 'Bab 3 • Penyebab Karhutla',
            'q' => '5. Mengapa api di lahan gambut tetap bisa menyala kembali meski permukaan tanahnya sudah tampak padam?',
            'options' => [
                'Karena api menjalar tersembunyi di bawah permukaan lapisan gambut kering (smoldering)',
                'Karena uap air di atas rawa bersifat mudah terbakar saat malam hari',
                'Karena lapisan mineral batu di dasar rawa menyimpan magma panas',
                'Karena angin laut selalu membawa percikan api baru setiap jam',
            ],
            'answer' => 0,
            'exp' => 'Pembakaran di bawah permukaan (smoldering) meninggalkan bara tersembunyi yang dapat menyulut api lagi saat tertiup angin.',
        ],
        [
            'bab' => 'Bab 3 • Penyebab Karhutla',
            'q' => '6. Kombinasi kondisi manakah yang paling memicu terjadinya kebakaran besar di lahan gambut?',
            'options' => [
                'Sekat kanal aktif, curah hujan tinggi, dan patroli MPA rutin',
                'Drainase berlebihan, pembukaan lahan dengan api/kelalaian, serta kemarau panjang akibat El Nino',
                'Penanaman sagu rawa dan pemeliharaan sumur bor di sekitar desa',
                'Genangan air alami di kubah gambut dengan tutupan hutan rapat',
            ],
            'answer' => 1,
            'exp' => 'Gambut yang dikeringkan oleh kanal ditambah cuaca ekstrem El Nino sangat rentan terbakar akibat api pembukaan lahan maupun puntung rokok.',
        ],
        [
            'bab' => 'Bab 4 • Dampak & ISPU',
            'q' => '7. Kandungan utama dalam kabut asap kebakaran gambut yang berbahaya karena dapat masuk jauh ke paru-paru adalah...',
            'options' => [
                'Partikel halus PM2.5',
                'Uap air bersih',
                'Butiran pasir kuarsa kasar',
                'Gas oksigen murni',
            ],
            'answer' => 0,
            'exp' => 'Partikel PM2.5 berukuran sangat halus sehingga mudah masuk ke saluran pernapasan dalam dan memicu ISPA maupun serangan asma.',
        ],
        [
            'bab' => 'Bab 4 • Dampak & ISPU',
            'q' => '8. Jika suatu wilayah mencatat angka ISPU sebesar 240 akibat kabut asap gambut, status kualitas udaranya adalah...',
            'options' => [
                'Sedang (51–100)',
                'Tidak Sehat (101–200)',
                'Sangat Tidak Sehat (201–300)',
                'Baik (0–50)',
            ],
            'answer' => 2,
            'exp' => 'Rentang ISPU 201–300 termasuk kategori Sangat Tidak Sehat yang berdampak serius bagi masyarakat luas, terutama kelompok rentan.',
        ],
        [
            'bab' => 'Bab 5 • Regulasi & Kelembagaan',
            'q' => '9. Regulasi di Indonesia (PP No. 71 Tahun 2014 jo. PP No. 57 Tahun 2016) menetapkan bahwa pembukaan lahan gambut dengan cara membakar adalah...',
            'options' => [
                'Diperbolehkan asalkan dilakukan di musim kemarau',
                'Dilarang keras dan dapat dikenai sanksi pidana maupun perdata',
                'Diwajibkan untuk mempercepat pertumbuhan tanaman rawa',
                'Hanya dilarang apabila dilakukan di dekat jalan raya',
            ],
            'answer' => 1,
            'exp' => 'Pembukaan lahan dengan membakar dilarang oleh undang-undang dan dapat dikenakan sanksi pidana serta perdata.',
        ],
        [
            'bab' => 'Bab 5 • Regulasi & Kelembagaan',
            'q' => '10. Urutan pendekatan 3R dalam restorasi gambut yang dikoordinasikan oleh BRGM adalah...',
            'options' => [
                'Rewetting (pembasahan kembali), Revegetation (penanaman kembali), dan Revitalization (revitalisasi ekonomi)',
                'Reduce, Reuse, dan Recycle limbah rumah tangga',
                'Replanting lahan kering, Relokasi warga, dan Reduksi curah hujan',
                'Reclamation, Road-building, dan Resettlement',
            ],
            'answer' => 0,
            'exp' => '3R dimulai dari membasahi kembali gambut (Rewetting), menanam tanaman asli rawa (Revegetation), dan menguatkan ekonomi ramah air (Revitalization).',
        ],
        [
            'bab' => 'Bab 6 • Peran Masyarakat',
            'q' => '11. Mengapa budidaya paludikultur (seperti sagu, purun, jelutung, dan madu kelulut) sangat dianjurkan bagi warga di sekitar gambut?',
            'options' => [
                'Karena membutuhkan penggalian parit dalam agar lahan cepat kering',
                'Karena menjaga gambut tetap basah dan aman dari kebakaran sekaligus memberi penghasilan warga',
                'Karena tanaman tersebut hanya bisa tumbuh setelah lahan dibakar terlebih dahulu',
                'Karena menggantikan seluruh hutan alami dengan tanaman dataran tinggi',
            ],
            'answer' => 1,
            'exp' => 'Paludikultur menyelaraskan kelestarian hidrologi gambut dengan kesejahteraan ekonomi masyarakat tanpa pengeringan dan pembakaran.',
        ],
        [
            'bab' => 'Bab 6 • Peran Masyarakat',
            'q' => '12. Garda terdepan di tingkat desa yang bertugas memantau titik panas, berpatroli, dan melakukan pemadaman awal adalah...',
            'options' => [
                'Masyarakat Peduli Api (MPA)',
                'Tim Penggali Kanal Drainase',
                'Relawan Pembakaran Sampah Terbuka',
                'Pengawas Lahan Kering Perkotaan',
            ],
            'answer' => 0,
            'exp' => 'MPA berperan langsung dalam pencegahan, pemantauan dini titik panas, dan pemadaman awal sebelum kebakaran meluas.',
        ],
    ],
];
