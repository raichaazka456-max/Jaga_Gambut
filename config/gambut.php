<?php

return [

    // Kartu Drag & Drop. target: zona-kanal | zona-rawan | zona-bekas | zona-larangan
    'cards' => [
        ['id'=>'sekat','target'=>'zona-kanal','color'=>'#38bdf8','title'=>'Bangun Sekat Kanal','desc'=>'Menahan laju air di saluran drainase agar muka air gambut naik kembali.','exp'=>'Tepat (+100)! Sekat kanal memperlambat keluarnya air dari saluran drainase sehingga gambut kembali basah (Rewetting).','icon'=>'<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M4 10h16M4 15h16"/>'],
        ['id'=>'bakar','target'=>'zona-larangan','color'=>'#f97316','title'=>'Bakar Semak Buka Lahan','desc'=>'Membersihkan lahan dengan api di musim kemarau demi biaya murah.','exp'=>'Tepat diblokir (+100)! Membakar semak di lahan gambut memicu bara tersembunyi yang menjalar di bawah tanah.','icon'=>'<path d="M12 2c2 4 6 6 6 11a6 6 0 0 1-12 0c0-3 2-5 3-7 0 2 2 3 3 3 0-3 0-5 0-7z"/>'],
        ['id'=>'pltb','target'=>'zona-rawan','color'=>'#34d399','title'=>'Metode PLTB (Tanpa Bakar)','desc'=>'Pencacahan biomassa menjadi kompos organik tanpa memicu bara api.','exp'=>'Benar (+100)! Pembukaan Lahan Tanpa Bakar (PLTB) memanfaatkan serasah menjadi kompos tanpa memicu api bawah tanah.','icon'=>'<path d="M12 22V12M12 12C12 7 7 4 3 4c0 5 3 8 9 8zM12 12c0-5 5-8 9-8 0 5-3 8-9 8z"/>'],
        ['id'=>'parit','target'=>'zona-larangan','color'=>'#fbbf24','title'=>'Gali Parit Pengering Baru','desc'=>'Membuat saluran baru untuk menguras air gambut secara berlebihan.','exp'=>'Tepat diblokir (+100)! Menggali parit baru mempercepat pengeringan gambut hingga melewati batas kritis -40 cm.','icon'=>'<path d="M3 17h18M6 17l3-9h6l3 9"/>'],
        ['id'=>'tanam','target'=>'zona-bekas','color'=>'#10b981','title'=>'Tanam Belangeran & Purun','desc'=>'Revegetasi dengan spesies asli rawa gambut yang adaptif genangan.','exp'=>'Hebat (+100)! Belangeran dan purun adalah tumbuhan asli rawa gambut yang mampu bertahan di tanah asam dan tergenang.','icon'=>'<path d="M7 20h10M12 20V8M12 8c-3 0-5-2-5-5 3 0 5 2 5 5zM12 11c3 0 5-2 5-5-3 0-5 2-5 5z"/>'],
        ['id'=>'puntung','target'=>'zona-larangan','color'=>'#ef4444','title'=>'Buang Puntung Rokok','desc'=>'Membuang bara kecil sembarangan di atas serasah gambut kering.','exp'=>'Tepat diblokir (+100)! Puntung rokok yang masih menyala dapat menyulut lapisan gambut kering yang mudah terbakar.','icon'=>'<rect x="2" y="13" width="16" height="4" rx="1"/><path d="M18 13v4M21 9c0 2-1 2-1 4"/>'],
        ['id'=>'timbun','target'=>'zona-kanal','color'=>'#38bdf8','title'=>'Timbun Kanal (Backfilling)','desc'=>'Menutup kanal lama dengan tanah atau material setempat agar air tertahan.','exp'=>'Tepat (+100)! Penimbunan kanal menutup jalur pengeluaran air sehingga muka air tanah naik (Rewetting).','icon'=>'<path d="M3 18h18M5 18l4-8 3 4 3-6 4 10"/>'],
        ['id'=>'tebang','target'=>'zona-larangan','color'=>'#fbbf24','title'=>'Tebang Pohon Penaung Gambut','desc'=>'Menebang pohon rawa yang menaungi tanah dan menjaga kelembapan.','exp'=>'Tepat diblokir (+100)! Tanpa kanopi, tanah gambut terpapar terik matahari, cepat kering, dan mudah terbakar.','icon'=>'<path d="M4 20l9-9M13 11l4-6 3 3-6 4zM3 21h6"/>'],
        ['id'=>'sumur','target'=>'zona-rawan','color'=>'#34d399','title'=>'Bangun Sumur Bor','desc'=>'Menyediakan sumber air siaga untuk membasahi lahan saat ada titik api kecil.','exp'=>'Benar (+100)! Sumur bor adalah sarana pencegahan: air siap dipakai untuk membasahi gambut sebelum api membesar.','icon'=>'<rect x="6" y="3" width="12" height="4" rx="1"/><path d="M12 7v14M8 21h8"/>'],
        ['id'=>'jelutung','target'=>'zona-bekas','color'=>'#10b981','title'=>'Tanam Jelutung Rawa','desc'=>'Menanam pohon rawa bernilai ekonomi (getah) pada lahan yang telah terbakar.','exp'=>'Hebat (+100)! Jelutung rawa adalah tanaman asli gambut yang memulihkan tutupan sekaligus memberi penghasilan.','icon'=>'<path d="M12 21V9M12 9a5 5 0 0 0-5-5 5 5 0 0 0 5 5zM12 13a5 5 0 0 1 5-5 5 5 0 0 1-5 5z"/>'],
        ['id'=>'sampah','target'=>'zona-larangan','color'=>'#ef4444','title'=>'Bakar Sampah di Tepi Gambut','desc'=>'Membakar tumpukan sampah di dekat lahan gambut yang sedang kering.','exp'=>'Tepat diblokir (+100)! Bara dari pembakaran sampah mudah merambat ke serasah dan gambut kering di sekitarnya.','icon'=>'<path d="M5 7h14M9 7V4h6v3M7 7l1 13h8l1-13"/>'],
        ['id'=>'embung','target'=>'zona-kanal','color'=>'#38bdf8','title'=>'Bangun Embung Penampung','desc'=>'Kolam penampung air hujan untuk menjaga cadangan air di musim kemarau.','exp'=>'Tepat (+100)! Embung menyimpan air sehingga cadangan air kawasan tetap ada saat kemarau (mendukung Rewetting).','icon'=>'<path d="M12 3c3 4 6 7 6 11a6 6 0 0 1-12 0c0-4 3-7 6-11z"/>'],
        ['id'=>'mpa','target'=>'zona-rawan','color'=>'#34d399','title'=>'Patroli Masyarakat Peduli Api','desc'=>'Warga desa berpatroli, memantau titik panas, dan memadamkan api sejak dini.','exp'=>'Benar (+100)! Patroli Masyarakat Peduli Api (MPA) mendeteksi dan memadamkan api sebelum meluas.','icon'=>'<circle cx="12" cy="8" r="3.5"/><path d="M5 21c0-4 3-6 7-6s7 2 7 6"/>'],
    ],

    // Kuis: answer = indeks opsi yang benar (mulai dari 0)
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

    // Materi tambahan
    'materi' => [
        ['key'=>'gambut','title'=>'Apa Itu Gambut?','intro'=>'Gambut adalah tanah organik yang terbentuk dari sisa tumbuhan yang tertimbun dan tidak membusuk sempurna karena kondisi tergenang air.','points'=>[
            ['Proses Pembentukan','Sisa daun, ranting, dan akar menumpuk di rawa. Karena kekurangan oksigen akibat genangan air, pembusukan berjalan sangat lambat sehingga bahan organik menumpuk selama ribuan tahun dengan laju pertambahan hanya beberapa milimeter per tahun.'],
            ['Ciri-ciri Fisik','Gambut berwarna cokelat tua hingga hitam, bersifat asam, miskin hara mineral, dan sangat ringan. Lapisan gambut umumnya didefinisikan sebagai tanah organik dengan ketebalan sekitar 50 cm atau lebih.'],
            ['Mengapa Sulit Pulih','Karena terbentuk sangat lambat, gambut yang terbakar atau menyusut tidak dapat tergantikan dalam waktu singkat. Kerusakan gambut praktis bersifat tidak dapat dipulihkan dalam skala hidup manusia.']]],
        ['key'=>'hidrologi','title'=>'Hidrologi & TMA','intro'=>'Air adalah kunci keselamatan gambut. Tinggi Muka Air (TMA) menentukan apakah gambut berfungsi sebagai spons atau berubah menjadi bahan bakar.','points'=>[
            ['Gambut Sebagai Spons','Pori-pori gambut mampu menyimpan air dalam jumlah sangat besar, berkali-kali lipat dari beratnya sendiri. Fungsi ini membantu menahan banjir saat hujan dan melepas air perlahan saat kemarau.'],
            ['Batas Kritis -40 cm','Bila TMA turun lebih dari 40 cm di bawah permukaan, lapisan atas gambut mengering dan kehilangan kemampuan menyerap air kembali. Pada kondisi ini percikan api kecil saja dapat memicu bara.'],
            ['Peran Kanal Drainase','Kanal yang dibuat untuk mengeringkan lahan bekerja seperti lubang di bak mandi: air gambut terus mengalir keluar. Itulah sebabnya sekat kanal menjadi langkah utama pembasahan kembali.']]],
        ['key'=>'penyebab','title'=>'Penyebab Karhutla','intro'=>'Hampir seluruh kebakaran lahan gambut berkaitan dengan aktivitas manusia, diperparah oleh kondisi gambut yang sudah kering.','points'=>[
            ['Pembukaan Lahan dengan Api','Membakar semak untuk membuka lahan terasa murah dan cepat, tetapi di lahan gambut api tidak berhenti di permukaan. Bara menjalar ke dalam dan sulit dikendalikan.'],
            ['Drainase Berlebihan','Pembuatan parit dan kanal yang tidak terkendali menurunkan TMA sehingga gambut menjadi kering dan siap terbakar bahkan oleh sumber api kecil.'],
            ['Kelalaian & Cuaca Ekstrem','Puntung rokok, api unggun, atau pembakaran sampah dapat menjadi pemicu. Musim kemarau panjang dan fenomena iklim seperti El Nino memperbesar peluang kebakaran meluas.']]],
        ['key'=>'dampak','title'=>'Dampak & ISPU','intro'=>'Kebakaran gambut menghasilkan asap pekat yang dampaknya melintasi wilayah, bahkan batas negara.','points'=>[
            ['Kesehatan','Asap mengandung partikel halus PM2.5 yang dapat masuk jauh ke paru-paru dan memicu ISPA, iritasi mata, serta memperburuk asma. Kelompok paling rentan adalah bayi, anak-anak, lansia, dan ibu hamil.'],
            ['Membaca ISPU','Kategori ISPU: 0-50 Baik, 51-100 Sedang, 101-200 Tidak Sehat, 201-300 Sangat Tidak Sehat, dan 301 ke atas Berbahaya. Semakin tinggi angkanya, semakin perlu membatasi aktivitas luar ruangan dan memakai masker yang sesuai.'],
            ['Lingkungan & Ekonomi','Asap melumpuhkan transportasi, menutup sekolah, dan mengganggu usaha warga. Di sisi lain, karbon yang terlepas mempercepat perubahan iklim dan satwa rawa kehilangan habitatnya.']]],
        ['key'=>'regulasi','title'=>'Regulasi & Kelembagaan','intro'=>'Perlindungan gambut didukung aturan hukum dan lembaga khusus yang menangani restorasi.','points'=>[
            ['Aturan Perlindungan','Pengelolaan ekosistem gambut diatur antara lain dalam PP Nomor 71 Tahun 2014 yang diubah dengan PP Nomor 57 Tahun 2016. Aturan ini memuat kriteria kerusakan gambut, termasuk TMA yang lebih dari 40 cm di bawah permukaan.'],
            ['Larangan Membakar','Pembukaan lahan dengan cara membakar dilarang dan dapat dikenai sanksi pidana serta perdata berdasarkan undang-undang perlindungan dan pengelolaan lingkungan hidup serta undang-undang kehutanan dan perkebunan.'],
            ['Lembaga Restorasi','Restorasi gambut dikoordinasikan oleh Badan Restorasi Gambut dan Mangrove (BRGM) bersama kementerian, pemerintah daerah, dan masyarakat dengan pendekatan 3R: Rewetting, Revegetation, Revitalization.']]],
        ['key'=>'peran','title'=>'Peran Masyarakat','intro'=>'Keberhasilan menjaga gambut sangat bergantung pada warga yang tinggal paling dekat dengan lahan.','points'=>[
            ['Masyarakat Peduli Api','MPA memantau titik panas, berpatroli, dan melakukan pemadaman awal. Deteksi dini membuat api kecil tidak sempat menjadi bencana besar.'],
            ['Paludikultur','Paludikultur adalah budidaya tanaman rawa tanpa mengeringkan gambut, misalnya purun untuk anyaman, jelutung rawa, sagu, perikanan rawa, dan madu kelulut. Cara ini menjaga gambut tetap basah sambil memberi penghasilan.'],
            ['Langkah Sehari-hari','Jangan membuang puntung rokok sembarangan, tidak membakar sampah, melaporkan titik api kepada aparat desa atau BPBD, dan ikut menjaga sekat kanal di lingkungan sekitar.']]],
    ],
];
