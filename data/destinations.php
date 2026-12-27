<?php
declare(strict_types=1);

/**
 * All 11 Sri Lanka Destinations (EN / DE / RU)
 * Each destination links to its relevant tours without implying every destination is a fixed standalone package.
 */
return [
    'bentota' => [
        'image' => 'editorial/hero-bentota-coast',
        'name'  => ['en' => 'Bentota', 'de' => 'Bentota', 'ru' => 'Бентота'],
        'intro' => [
            'en' => 'Our home on Sri Lanka’s south-west coast — known for golden beaches, sheltered lagoons, mangrove waterways and coastal fishing.',
            'de' => 'Unsere Heimat an der Südwestküste Sri Lankas – bekannt für goldene Strände, geschützte Lagunen, Mangrovenflüsse und Angeltouren.',
            'ru' => 'Наш дом на юго-западном побережье Шри-Ланки — золотые пляжи, спокойная лагуна, мангровая река и рыбалка.',
        ],
        'tours' => ['bentota-river-safari', 'sea-fishing', 'river-fishing', 'turtle-hatchery', 'water-sports'],
    ],
    'galle' => [
        'image' => 'editorial/tour-galle-fort',
        'name'  => ['en' => 'Galle', 'de' => 'Galle', 'ru' => 'Галле'],
        'intro' => [
            'en' => 'Historic UNESCO coastal fortress town featuring Dutch stone ramparts, ocean bastions, a white lighthouse and atmospheric lanes.',
            'de' => 'Historische Küstenstadt mit UNESCO-Weltkulturerbe Galle Fort, alten Festungsmauern, Leuchtturm und charmanten Gassen.',
            'ru' => 'Исторический прибрежный город с фортом Галле (ЮНЕСКО), старинными бастионами, маяком и колоритными улочками.',
        ],
        'tours' => ['galle-fort'],
    ],
    'hikkaduwa' => [
        'image' => 'editorial/tour-hikkaduwa-snorkel',
        'name'  => ['en' => 'Hikkaduwa', 'de' => 'Hikkaduwa', 'ru' => 'Хиккадува'],
        'intro' => [
            'en' => 'Vibrant coastal stretch south of Bentota, popular for warm clear waters, coral reefs and marine encounters.',
            'de' => 'Lebendiger Küstenort südlich von Bentota, beliebt für klares Meerwasser, Korallenriffe und Schnorchel-Erlebnisse.',
            'ru' => 'Популярный курорт к югу от Бентоты, известный прозрачными водами, коралловыми рифами и снорклингом.',
        ],
        'tours' => ['hikkaduwa-snorkeling', 'turtle-hatchery'],
    ],
    'yala' => [
        'image' => 'editorial/tour-yala-safari',
        'name'  => ['en' => 'Yala', 'de' => 'Yala', 'ru' => 'Яла'],
        'intro' => [
            'en' => 'Sri Lanka’s celebrated south-eastern wildlife sanctuary of dry-zone forests, lagoons and dramatic coastal plains.',
            'de' => 'Sri Lankas bekanntes Wildschutzgebiet im Südosten mit Trockenwäldern, Lagunen und abwechslungsreicher Tierwelt.',
            'ru' => 'Знаменитый заповедник на юго-востоке Шри-Ланки с саваннами, лагунами и богатой дикой природой.',
        ],
        'tours' => ['yala-national-park'],
    ],
    'udawalawe' => [
        'image' => 'real/safari-jeep-guests',
        'name'  => ['en' => 'Udawalawe', 'de' => 'Udawalawe', 'ru' => 'Удавалаве'],
        'intro' => [
            'en' => 'Open grasslands and reservoir shores beneath southern hills, renowned for wild Sri Lankan elephant herds.',
            'de' => 'Weite Graslandschaften und ein großer Stausee am Rand des Hochlands – berühmt für wilde Elefantenherden.',
            'ru' => 'Открытые равнины и берега водохранилища у подножия холмов, славящиеся стадами диких слонов.',
        ],
        'tours' => ['udawalawe-national-park'],
    ],
    'kandy' => [
        'image' => 'editorial/tour-kandy',
        'name'  => ['en' => 'Kandy', 'de' => 'Kandy', 'ru' => 'Канди'],
        'intro' => [
            'en' => 'Sri Lanka’s sacred hill capital wrapped around Kandy Lake, home to the Temple of the Sacred Tooth Relic.',
            'de' => 'Die historische Königsstadt rund um den Kandy-See – Heimat des berühmten Tempels des Heiligen Zahns.',
            'ru' => 'Священная горная столица Шри-Ланки вокруг озера Канди, где расположен Храм Зуба Будды.',
        ],
        'tours' => ['kandy'],
    ],
    'dambulla' => [
        'image' => 'editorial/tour-dambulla',
        'name'  => ['en' => 'Dambulla', 'de' => 'Dambulla', 'ru' => 'Дамбулла'],
        'intro' => [
            'en' => 'Ancient rock cave temples and Buddhist murals perched above the plains of Sri Lanka’s Cultural Triangle.',
            'de' => 'Jahrhundertealte Felsenhöhlentempel und buddhistische Wandmalereien im kulturellen Dreieck Sri Lankas.',
            'ru' => 'Древние пещерные храмы и росписи в самом сердце Культурного треугольника Шри-Ланки.',
        ],
        'tours' => ['dambulla', 'sigiriya'],
    ],
    'sigiriya' => [
        'image' => 'editorial/tour-sigiriya',
        'name'  => ['en' => 'Sigiriya', 'de' => 'Sigiriya', 'ru' => 'Сигирия'],
        'intro' => [
            'en' => 'The iconic UNESCO Lion Rock fortress rising above ancient water gardens and emerald forest canopy.',
            'de' => 'Die ikonische UNESCO-Felsenfestung über historischen Wassergärten und weiten grünen Wäldern.',
            'ru' => 'Знаменитая скальная крепость ЮНЕСКО, возвышающаяся над древними садами и зелёными джунглями.',
        ],
        'tours' => ['sigiriya', 'dambulla'],
    ],
    'nuwara-eliya' => [
        'image' => 'editorial/tour-kandy',
        'name'  => ['en' => 'Nuwara Eliya', 'de' => 'Nuwara Eliya', 'ru' => 'Нувара-Элия'],
        'intro' => [
            'en' => 'Cool highland valleys carpeted in Ceylon tea estates, misty ridges and scenic mountain waterfalls.',
            'de' => 'Kühle Hochlandtäler voller Ceylon-Teeplantagen, nebelverhangener Berge und rauschender Wasserfälle.',
            'ru' => 'Прохладные горные долины, покрытые цейлонскими чайными плантациями и водопадами.',
        ],
        'tours' => ['nuwara-eliya', 'ella'],
    ],
    'ella' => [
        'image' => 'editorial/tour-ella',
        'name'  => ['en' => 'Ella', 'de' => 'Ella', 'ru' => 'Элла'],
        'intro' => [
            'en' => 'Scenic hill-country haven celebrated for dramatic mountain gaps, lush green slopes and waterfalls.',
            'de' => 'Beliebter Hochlandort mit eindrucksvollen Bergpanoramen, grünen Hängen und Wasserfällen.',
            'ru' => 'Живописный горный уголок со знаменитыми панорамами ущелий, чайных склонов и водопадов.',
        ],
        'tours' => ['ella', 'nuwara-eliya'],
    ],
    'sinharaja' => [
        'image' => 'editorial/tour-sinharaja',
        'name'  => ['en' => 'Sinharaja', 'de' => 'Sinharaja', 'ru' => 'Синхараджа'],
        'intro' => [
            'en' => 'UNESCO biosphere lowland rainforest filled with emerald canopy, clear mountain streams and endemic wildlife.',
            'de' => 'UNESCO-Biosphärenreservat mit dichtem Tiefland-Regenwald, klaren Bächen und seltener Tier- und Pflanzenwelt.',
            'ru' => 'Биосферный заповедник ЮНЕСКО с густым тропическим лесом, горными ручьями и эндемичной природой.',
        ],
        'tours' => ['sinharaja-rain-forest'],
    ],
];
