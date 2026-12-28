<?php
declare(strict_types=1);

/**
 * Structured Tours & Activities Catalog (EN / DE / RU)
 * Organized into the 5 categories from the brief (A–E).
 * No fabricated prices, durations, pickup times, boat capacities, or certifications.
 */
return [
    'categories' => [
        'river-fishing',
        'marine-coastal',
        'cultural-heritage',
        'wildlife-nature',
        'hill-country',
    ],
    'featured_slugs' => [
        'bentota-river-safari',
        'sea-fishing',
        'turtle-hatchery',
        'hikkaduwa-snorkeling',
        'whale-dolphin-watching',
        'yala-national-park',
        'galle-fort',
        'sigiriya',
        'ella',
        'sinharaja-rain-forest',
        'water-sports',
    ],
    'popular_slugs' => [
        'bentota-river-safari',
        'sea-fishing',
        'galle-fort',
        'yala-national-park',
        'sigiriya',
        'whale-dolphin-watching',
    ],
    'items' => [
        // A. River & Fishing Experiences
        'bentota-river-safari' => [
            'category' => 'river-fishing',
            'image'    => 'editorial/hero-river-safari',
            'gallery'  => ['editorial/hero-river-safari', 'real/bentota-safari-photographers', 'real/bentota-safari-group', 'real/bentota-river-temple', 'real/bentota-crocodile', 'real/bentota-sea-eagle', 'real/bentota-monkeys'],
            'title'    => [
                'en' => 'Bentota River Safari',
                'de' => 'Bentota Fluss-Safari',
                'ru' => 'Речное сафари в Бентоте',
            ],
            'short'    => [
                'en' => 'Glide through lush mangrove tunnels, island temples and tranquil coastal waterways on the Bentota River.',
                'de' => 'Gleiten Sie durch grüne Mangroventunnel, vorbei an Inseltempeln und ruhigen Wasserwegen am Bentota-Fluss.',
                'ru' => 'Спокойная прогулка на лодке по мангровым тоннелям, мимо островных храмов и живописных проток реки Бентота.',
            ],
            'overview' => [
                'en' => 'Our signature Bentota River Safari explores the calm backwaters and dense mangrove corridors where the Bentota River meets the coast. Guided with over 20 years of local Bentota knowledge, the journey offers a peaceful look at Sri Lanka’s rich coastal ecosystem, birds, monkeys and riverine life.',
                'de' => 'Unsere beliebte Bentota Fluss-Safari führt Sie durch ruhige Nebenarme und dichte Mangrovenkorridore, wo der Bentota-Fluss auf die Küste trifft. Mit über 20 Jahren lokaler Erfahrung entdecken Sie in entspannter Atmosphäre das tropische Ökosystem, Vögel, Affen und das Leben am Fluss.',
                'ru' => 'Наше фирменное речное сафари проходит по тихим заводям и зелёным мангровым тоннелям реки Бентота. Благодаря более чем 20-летнему местному опыту вы увидите богатую прибрежную экосистему Шри-Ланки, птиц, обезьян и спокойную жизнь реки.',
            ],
            'highlights' => [
                'en' => [
                    'Navigate shaded mangrove tunnels along the Bentota River',
                    'Observe coastal birdlife, monkeys, water monitors and riverside habitats',
                    'Pass scenic river islands and local Buddhist shrines along the water',
                    'Relaxed pace tailored to families, couples and solo travellers',
                ],
                'de' => [
                    'Fahrt durch schattige Mangroventunnel entlang des Bentota-Flusses',
                    'Beobachtung von Küstenvögeln, Affen, Waranen und Flusslandschaften',
                    'Vorbei an kleinen Flussinseln und malerischen Tempeln am Ufer',
                    'Entspanntes Tempo – ideal für Familien, Paare und Alleinreisende',
                ],
                'ru' => [
                    'Прогулка по тенистым мангровым тоннелям реки Бентота',
                    'Наблюдение за прибрежными птицами, обезьянами, варанами и природой реки',
                    'Живописные речные острова и прибрежные буддийские храмы',
                    'Спокойный ритм — подходит для семей, пар и индивидуальных путешественников',
                ],
            ],
            'seo_title' => [
                'en' => 'Bentota River Safari | Mangrove Boat Safari – A S Ceylon Tours',
                'de' => 'Bentota Fluss-Safari | Mangroven-Bootstour – A S Ceylon Tours',
                'ru' => 'Речное сафари в Бентоте | Прогулка по манграм – A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Experience the Bentota River Safari with A S Ceylon Tours. Explore Bentota’s mangroves and coastal waterways with over 20 years of local tourism experience.',
                'de' => 'Erleben Sie die Bentota Fluss-Safari mit A S Ceylon Tours. Entdecken Sie Mangroven und Wasserwege mit über 20 Jahren lokaler Erfahrung.',
                'ru' => 'Речное сафари в Бентоте с A S Ceylon Tours. Мангровые заросли и водные протоки Шри-Ланки с более чем 20-летним местным опытом.',
            ],
        ],

        'sea-fishing' => [
            'category' => 'river-fishing',
            'image'    => 'editorial/hero-sea-fishing',
            'gallery'  => ['editorial/hero-sea-fishing', 'real/fishing-sea-boat', 'real/fishing-pelagic-catch', 'real/fishing-reef-haul', 'real/fishing-red-snapper', 'real/fishing-assorted-catch'],
            'title'    => [
                'en' => 'Sea Fishing in Bentota',
                'de' => 'Hochseeangeln in Bentota',
                'ru' => 'Морская рыбалка в Бентоте',
            ],
            'short'    => [
                'en' => 'Head out onto the Indian Ocean off Bentota for an authentic Sri Lankan coastal fishing experience.',
                'de' => 'Fahren Sie vor der Küste von Bentota auf den Indischen Ozean hinaus für ein authentisches Angelerlebnis.',
                'ru' => 'Выход в Индийский океан у берегов Бентоты для настоящей тропической морской рыбалки.',
            ],
            'overview' => [
                'en' => 'Bentota’s coastal waters are well known for rewarding ocean fishing outings. Whether you are an enthusiastic angler or trying sea fishing for the first time, A S Ceylon Tours arranges trips matched to sea conditions and your preferences.',
                'de' => 'Die Küstengewässer vor Bentota bieten hervorragende Bedingungen für abwechslungsreiche Angelausflüge auf dem Meer. Ob erfahrener Angler oder Einsteiger – A S Ceylon Tours organisiert Ihre Ausfahrt passend zu den Bedingungen und Ihren Wünschen.',
                'ru' => 'Прибрежные воды Бентоты прекрасно подходят для увлекательной океанской рыбалки. Независимо от того, опытный вы рыболов или пробуете впервые, A S Ceylon Tours организует выход с учётом погодных условий и ваших пожеланий.',
            ],
            'highlights' => [
                'en' => [
                    'Scenic ocean outing along Sri Lanka’s southern coastline',
                    'Guided with local Bentota coastal fishing knowledge',
                    'Suitable for both beginners and experienced anglers',
                    'Flexible scheduling coordinated directly via WhatsApp',
                ],
                'de' => [
                    'Ausfahrt auf den Indischen Ozean vor der Südküste Sri Lankas',
                    'Begleitet von lokalem Wissen über die Gewässer rund um Bentota',
                    'Geeignet für Anfänger ebenso wie für erfahrene Angler',
                    'Flexible Abstimmung direkt über WhatsApp',
                ],
                'ru' => [
                    'Выход в Индийский океан вдоль живописного южного побережья',
                    'Сопровождение с местным знанием рыболовных точек Бентоты',
                    'Подходит как новичкам, так и опытным любителям рыбалки',
                    'Гибкое согласование времени напрямую через WhatsApp',
                ],
            ],
            'seo_title' => [
                'en' => 'Bentota Sea Fishing Tours | Fishing in Sri Lanka – A S Ceylon Tours',
                'de' => 'Hochseeangeln in Bentota | Angeltouren Sri Lanka – A S Ceylon Tours',
                'ru' => 'Морская рыбалка в Бентоте | Рыбалка на Шри-Ланке – A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Book authentic sea fishing tours in Bentota, Sri Lanka with A S Ceylon Tours. Local expertise and direct WhatsApp enquiries.',
                'de' => 'Authentische Hochsee-Angeltouren in Bentota, Sri Lanka mit A S Ceylon Tours. Lokale Erfahrung und direkte WhatsApp-Anfrage.',
                'ru' => 'Морская рыбалка в Бентоте на Шри-Ланке с A S Ceylon Tours. Местный опыт и быстрая связь через WhatsApp.',
            ],
        ],

        'river-fishing' => [
            'category' => 'river-fishing',
            'image'    => 'real/fishing-river-catch',
            'gallery'  => ['real/fishing-river-catch', 'real/fishing-assorted-catch', 'editorial/hero-river-safari', 'real/bentota-mangrove-boat'],
            'title'    => [
                'en' => 'River Fishing in Bentota',
                'de' => 'Flussangeln in Bentota',
                'ru' => 'Речная рыбалка в Бентоте',
            ],
            'short'    => [
                'en' => 'Enjoy calm, sheltered fishing along the mangrove-lined waters of the Bentota River.',
                'de' => 'Genießen Sie entspanntes Angeln in den ruhigen, geschützten Gewässern des Bentota-Flusses.',
                'ru' => 'Спокойная рыбалка в тихих защищённых водах реки Бентота среди мангровых берегов.',
            ],
            'overview' => [
                'en' => 'Ideal for travellers who prefer tranquil water over open ocean swells, river fishing in Bentota combines the serenity of the mangrove waterways with hands-on angling guided by local knowledge.',
                'de' => 'Ideal für Reisende, die ruhiges Wasser dem offenen Meer vorziehen: Das Flussangeln in Bentota verbindet die Stille der Mangrovenlandschaft mit entspanntem Angeln unter lokaler Begleitung.',
                'ru' => 'Отличный вариант для тех, кто предпочитает спокойную воду открытому океану: речная рыбалка в Бентоте сочетает тишину мангровых проток с увлекательной ловлей в сопровождении местного гида.',
            ],
            'highlights' => [
                'en' => [
                    'Calm, sheltered waterways surrounded by lush Bentota greenery',
                    'Great for families, beginners and relaxed morning or afternoon outings',
                    'Can be combined with a Bentota River Safari on request',
                    'Personal guidance in English, German and Russian',
                ],
                'de' => [
                    'Ruhige, geschützte Flussarme inmitten tropischer Natur',
                    'Wunderbar geeignet für Familien, Einsteiger und entspannte Ausflüge',
                    'Auf Wunsch kombinierbar mit einer Bentota Fluss-Safari',
                    'Persönliche Betreuung auf Deutsch, Englisch und Russisch',
                ],
                'ru' => [
                    'Тихие, защищённые от волн водные протоки среди тропической зелени',
                    'Подходит для семей, новичков и неспешного отдыха на воде',
                    'По желанию можно совместить с речным сафари по Бентоте',
                    'Общение на русском, английском и немецком языках',
                ],
            ],
            'seo_title' => [
                'en' => 'River Fishing in Bentota Sri Lanka | A S Ceylon Tours',
                'de' => 'Flussangeln in Bentota Sri Lanka | A S Ceylon Tours',
                'ru' => 'Речная рыбалка в Бентоте на Шри-Ланке | A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Relaxed river fishing excursions on the Bentota River with A S Ceylon Tours. Calm mangrove waters and local Bentota guidance.',
                'de' => 'Entspanntes Flussangeln auf dem Bentota-Fluss mit A S Ceylon Tours. Ruhige Mangrovengewässer und lokale Begleitung.',
                'ru' => 'Речная рыбалка на реке Бентота с A S Ceylon Tours. Спокойные воды и местное сопровождение.',
            ],
        ],

        // B. Marine & Coastal Experiences
        'turtle-hatchery' => [
            'category' => 'marine-coastal',
            'image'    => 'real/turtle-shallow-water',
            'gallery'  => ['real/turtle-shallow-water', 'editorial/hero-bentota-coast'],
            'title'    => [
                'en' => 'Turtle Hatchery Visit',
                'de' => 'Besuch einer Schildkrötenstation',
                'ru' => 'Посещение черепаховой фермы',
            ],
            'short'    => [
                'en' => 'Learn about Sri Lanka’s coastal sea turtle conservation efforts along the southern beaches near Bentota.',
                'de' => 'Erfahren Sie mehr über den Schutz der Meeresschildkröten entlang der Südküste nahe Bentota.',
                'ru' => 'Познакомьтесь с сохранением морских черепах на южном побережье недалеко от Бентоты.',
            ],
            'overview' => [
                'en' => 'Sri Lanka’s south-west beaches are important nesting grounds for several sea turtle species. A visit to a local coastal turtle hatchery near Bentota offers an informative stop for families and nature lovers interested in marine conservation.',
                'de' => 'Die Strände im Südwesten Sri Lankas sind wichtige Nistplätze mehrerer Meeresschildkrötenarten. Der Besuch einer Schildkrötenstation nahe Bentota ist ein interessantes Erlebnis für Familien und Naturfreunde.',
                'ru' => 'Пляжи юго-запада Шри-Ланки — важные места гнездования морских черепах. Посещение черепаховой фермы неподалёку от Бентоты станет познавательной остановкой для семей и любителей природы.',
            ],
            'highlights' => [
                'en' => [
                    'Discover the different sea turtle species visiting Sri Lanka’s coast',
                    'Learn about egg protection and rehabilitation efforts',
                    'Easy coastal excursion close to Bentota',
                    'Ideal for families with children and wildlife enthusiasts',
                ],
                'de' => [
                    'Kennenlernen der verschiedenen Meeresschildkrötenarten Sri Lankas',
                    'Einblicke in Schutz- und Pflegeprojekte entlang der Küste',
                    'Bequemer Ausflug in kurzer Entfernung von Bentota',
                    'Ideal für Familien mit Kindern und Naturliebhaber',
                ],
                'ru' => [
                    'Знакомство с видами морских черепах побережья Шри-Ланки',
                    'Рассказ о защите кладок и восстановлении черепах',
                    'Удобная прибрежная поездка недалеко от Бентоты',
                    'Отлично подходит для семей с детьми',
                ],
            ],
            'seo_title' => [
                'en' => 'Turtle Hatchery Visit near Bentota | A S Ceylon Tours',
                'de' => 'Schildkrötenstation bei Bentota besuchen | A S Ceylon Tours',
                'ru' => 'Черепаховая ферма рядом с Бентотой | A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Visit a coastal turtle hatchery near Bentota with A S Ceylon Tours and learn about Sri Lanka’s sea turtle conservation.',
                'de' => 'Besuchen Sie eine Schildkrötenstation nahe Bentota mit A S Ceylon Tours und erfahren Sie mehr über den Meeresschildkrötenschutz.',
                'ru' => 'Посетите черепаховую ферму возле Бентоты с A S Ceylon Tours и узнайте о сохранении морских черепах.',
            ],
        ],

        'hikkaduwa-snorkeling' => [
            'category' => 'marine-coastal',
            'image'    => 'editorial/tour-hikkaduwa-snorkel',
            'gallery'  => ['editorial/tour-hikkaduwa-snorkel', 'real/turtle-shallow-water', 'editorial/hero-bentota-coast'],
            'title'    => [
                'en' => 'Snorkeling in Hikkaduwa',
                'de' => 'Schnorcheln in Hikkaduwa',
                'ru' => 'Снорклинг в Хиккадуве',
            ],
            'short'    => [
                'en' => 'Explore clear coastal waters, coral gardens and tropical reef fish off the lively beaches of Hikkaduwa.',
                'de' => 'Entdecken Sie klare Küstengewässer, Korallengärten und bunte Rifffische vor den Stränden von Hikkaduwa.',
                'ru' => 'Исследуйте прозрачные прибрежные воды, коралловые рифы и тропических рыб у берегов Хиккадувы.',
            ],
            'overview' => [
                'en' => 'Just south of Bentota, Hikkaduwa is one of Sri Lanka’s most popular coastal spots for snorkeling in warm Indian Ocean waters. A S Ceylon Tours helps arrange your coastal outing from Bentota.',
                'de' => 'Nur ein Stück südlich von Bentota zählt Hikkaduwa zu den beliebtesten Küstenorten Sri Lankas zum Schnorcheln im warmen Indischen Ozean. A S Ceylon Tours organisiert Ihren Ausflug entspannt ab Bentota.',
                'ru' => 'К югу от Бентоты расположена Хиккадува — одно из самых популярных мест на Шри-Ланке для снорклинга в тёплых водах Индийского океана. A S Ceylon Tours организует поездку из Бентоты.',
            ],
            'highlights' => [
                'en' => [
                    'Warm, clear coastal waters south of Bentota',
                    'Chance to see vibrant tropical fish and coastal reefs',
                    'Can be combined with a Galle Fort or coastal sightseeing day',
                    'Seasonal sea conditions advised honestly before booking',
                ],
                'de' => [
                    'Warmes, klares Küstenwasser südlich von Bentota',
                    'Bunte tropische Fische und Korallenriffe entdecken',
                    'Gut kombinierbar mit einem Ausflug nach Galle Fort',
                    'Ehrliche Beratung zu den jeweiligen Meeresbedingungen',
                ],
                'ru' => [
                    'Тёплые и прозрачные прибрежные воды к югу от Бентоты',
                    'Яркие тропические рыбы и прибрежный коралловый риф',
                    'Легко совместить с поездкой в форт Галле',
                    'Честные рекомендации по сезону и состоянию океана',
                ],
            ],
            'seo_title' => [
                'en' => 'Snorkeling in Hikkaduwa from Bentota | A S Ceylon Tours',
                'de' => 'Schnorcheln in Hikkaduwa ab Bentota | A S Ceylon Tours',
                'ru' => 'Снорклинг в Хиккадуве из Бентоты | A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Plan a snorkeling excursion to Hikkaduwa from Bentota with A S Ceylon Tours. Coral reefs and warm Indian Ocean waters.',
                'de' => 'Planen Sie einen Schnorchelausflug nach Hikkaduwa ab Bentota mit A S Ceylon Tours.',
                'ru' => 'Организация поездки на снорклинг в Хиккадуву из Бентоты с A S Ceylon Tours.',
            ],
        ],

        'whale-dolphin-watching' => [
            'category' => 'marine-coastal',
            'image'    => 'editorial/tour-whale-watching',
            'gallery'  => ['editorial/tour-whale-watching', 'editorial/hero-bentota-coast'],
            'title'    => [
                'en' => 'Whale & Dolphin Watching',
                'de' => 'Wal- & Delfinbeobachtung',
                'ru' => 'Наблюдение за китами и дельфинами',
            ],
            'short'    => [
                'en' => 'Venture offshore along Sri Lanka’s southern coast for a memorable ocean wildlife excursion.',
                'de' => 'Fahren Sie an der Südküste Sri Lankas aufs offene Meer hinaus für ein beeindruckendes Meereserlebnis.',
                'ru' => 'Морская прогулка у южного побережья Шри-Ланки для наблюдения за обитателями Индийского океана.',
            ],
            'overview' => [
                'en' => 'Sri Lanka’s southern ocean waters are renowned as a seasonal corridor for marine giants and playful pods of dolphins. A S Ceylon Tours arranges coastal excursions from Bentota with guidance on the best seasonal windows.',
                'de' => 'Die Gewässer vor Sri Lankas Südküste sind saisonal bekannt für Meeresriesen und verspielte Delfinschulen. A S Ceylon Tours unterstützt Sie bei der Planung ab Bentota und berät zur besten Reisezeit.',
                'ru' => 'Воды южного побережья Шри-Ланки известны сезонной миграцией китов и стаями дельфинов. A S Ceylon Tours поможет организовать поездку из Бентоты и подскажет лучшее время по сезону.',
            ],
            'highlights' => [
                'en' => [
                    'Early morning ocean excursion off Sri Lanka’s southern coast',
                    'Opportunity to observe whales and dolphins in their natural habitat',
                    'Honest advice on seasonal ocean conditions',
                    'Direct coordination from your stay in Bentota',
                ],
                'de' => [
                    'Morgendliche Bootsausfahrt vor der Südküste Sri Lankas',
                    'Gelegenheit, Wale und Delfine in freier Natur zu beobachten',
                    'Ehrliche Einschätzung der saisonalen Bedingungen',
                    'Direkte Organisation ab Ihrer Unterkunft in Bentota',
                ],
                'ru' => [
                    'Утренний выход в океан у южного побережья Шри-Ланки',
                    'Возможность увидеть китов и дельфинов в естественной среде',
                    'Честная информация о сезонных условиях океана',
                    'Удобная организация поездки из Бентоты',
                ],
            ],
            'seo_title' => [
                'en' => 'Whale & Dolphin Watching Sri Lanka | A S Ceylon Tours',
                'de' => 'Wal- und Delfinbeobachtung Sri Lanka | A S Ceylon Tours',
                'ru' => 'Наблюдение за китами и дельфинами на Шри-Ланке | A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Arrange a whale and dolphin watching excursion along Sri Lanka’s south coast with A S Ceylon Tours in Bentota.',
                'de' => 'Planen Sie eine Wal- und Delfinbeobachtung an der Südküste Sri Lankas mit A S Ceylon Tours.',
                'ru' => 'Организация поездки на наблюдение за китами и дельфинами на юге Шри-Ланки с A S Ceylon Tours.',
            ],
        ],

        'water-sports' => [
            'category' => 'marine-coastal',
            'image'    => 'editorial/hero-bentota-coast',
            'gallery'  => ['editorial/hero-bentota-coast', 'editorial/hero-sea-fishing'],
            'title'    => [
                'en' => 'Water Sports in Bentota',
                'de' => 'Wassersport in Bentota',
                'ru' => 'Водные виды спорта в Бентоте',
            ],
            'short'    => [
                'en' => 'Enjoy active fun on Bentota’s sunlit lagoon and beaches with a range of water-based activities.',
                'de' => 'Aktiv unterwegs auf der sonnigen Lagune und am Strand von Bentota mit vielfältigen Wassersportmöglichkeiten.',
                'ru' => 'Активный отдых на солнечной лагуне и пляжах Бентоты с разнообразными водными развлечениями.',
            ],
            'overview' => [
                'en' => 'Bentota is famous across Sri Lanka for its sheltered lagoon and golden shoreline, making it a favourite hub for water sports. Let A S Ceylon Tours help connect you with the activities that match your energy level.',
                'de' => 'Bentota ist in ganz Sri Lanka bekannt für seine geschützte Lagune und den weitläufigen Strand – ein beliebter Ort für Wassersport. A S Ceylon Tours hilft Ihnen, die passenden Aktivitäten zu organisieren.',
                'ru' => 'Бентота славится на всю Шри-Ланку своей защищённой лагуной и золотым пляжем — отличным местом для водных видов спорта. A S Ceylon Tours поможет подобрать активности по вашему вкусу.',
            ],
            'highlights' => [
                'en' => [
                    'Sheltered Bentota lagoon and scenic golden coastline',
                    'Range of active coastal experiences for couples, friends and families',
                    'Conveniently located right in Bentota',
                    'Simple booking coordination via WhatsApp',
                ],
                'de' => [
                    'Geschützte Lagune von Bentota und malerische Küste',
                    'Abwechslungsreiche Wasseraktivitäten für Paare, Freunde und Familien',
                    'Direkt vor Ort in Bentota gelegen',
                    'Unkomplizierte Abstimmung über WhatsApp',
                ],
                'ru' => [
                    'Защищённая лагуна Бентоты и живописное побережье',
                    'Разнообразные водные активности для пар, друзей и семей',
                    'Удобное расположение прямо в Бентоте',
                    'Быстрое согласование через WhatsApp',
                ],
            ],
            'seo_title' => [
                'en' => 'Water Sports in Bentota, Sri Lanka | A S Ceylon Tours',
                'de' => 'Wassersport in Bentota, Sri Lanka | A S Ceylon Tours',
                'ru' => 'Водные виды спорта в Бентоте, Шри-Ланка | A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Discover water sports in Bentota’s sunlit lagoon and beaches with A S Ceylon Tours.',
                'de' => 'Entdecken Sie Wassersport auf der Lagune und am Strand von Bentota mit A S Ceylon Tours.',
                'ru' => 'Водные виды спорта в лагуне и на пляжах Бентоты с A S Ceylon Tours.',
            ],
        ],

        // C. Cultural & Heritage Experiences
        'galle-fort' => [
            'category' => 'cultural-heritage',
            'image'    => 'editorial/tour-galle-fort',
            'gallery'  => ['editorial/tour-galle-fort', 'editorial/hero-bentota-coast'],
            'title'    => [
                'en' => 'Galle Fort Excursion',
                'de' => 'Ausflug nach Galle Fort',
                'ru' => 'Экскурсия в форт Галле',
            ],
            'short'    => [
                'en' => 'Walk centuries-old stone ramparts, ocean-view bastions, colonial streets and the iconic Galle lighthouse.',
                'de' => 'Spazieren Sie über jahrhundertealte Festungsmauern, historische Gassen und zum berühmten Leuchtturm von Galle.',
                'ru' => 'Прогулка по старинным бастионам, колониальным улочкам и к знаменитому маяку форта Галле.',
            ],
            'overview' => [
                'en' => 'A UNESCO World Heritage site on Sri Lanka’s southern coast, Galle Fort blends Portuguese, Dutch and Sri Lankan architectural heritage with sweeping Indian Ocean views, cafés and artisan shops.',
                'de' => 'Das UNESCO-Weltkulturerbe Galle Fort an der Südküste verbindet europäische Kolonialarchitektur mit sri-lankischer Kultur, weiten Ausblicken auf den Ozean, kleinen Galerien und Cafés.',
                'ru' => 'Объект Всемирного наследия ЮНЕСКО на южном побережье Шри-Ланки: форт Галле сочетает историческую архитектуру, панорамы Индийского океана, уютные улочки и лавки ремесленников.',
            ],
            'highlights' => [
                'en' => [
                    'Walk the historic Dutch stone ramparts overlooking the ocean',
                    'Visit the iconic white Galle Lighthouse and maritime bastions',
                    'Explore charming cobblestone lanes, heritage architecture and boutiques',
                    'Easy day excursion from Bentota along the southern coast',
                ],
                'de' => [
                    'Spaziergang auf den historischen Festungsmauern über dem Indischen Ozean',
                    'Besuch des berühmten weißen Leuchtturms von Galle',
                    'Erkundung historischer Gassen, Kolonialbauten und kleiner Geschäfte',
                    'Bequemer Tagesausflug ab Bentota entlang der Südküste',
                ],
                'ru' => [
                    'Прогулка по историческим крепостным стенам над океаном',
                    'Знаменитый белый маяк Галле и старинные бастионы',
                    'Атмосферные улочки, архитектура и сувенирные лавки',
                    'Удобная поездка из Бентоты вдоль южного побережья',
                ],
            ],
            'seo_title' => [
                'en' => 'Galle Fort Excursion from Bentota | A S Ceylon Tours',
                'de' => 'Galle Fort Ausflug ab Bentota | A S Ceylon Tours',
                'ru' => 'Экскурсия в форт Галле из Бентоты | A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Explore UNESCO-listed Galle Fort from Bentota with A S Ceylon Tours. Historic ramparts, lighthouse and southern coastal charm.',
                'de' => 'Entdecken Sie das UNESCO-Welterbe Galle Fort ab Bentota mit A S Ceylon Tours.',
                'ru' => 'Экскурсия в форт Галле (ЮНЕСКО) из Бентоты с A S Ceylon Tours.',
            ],
        ],

        'kandy' => [
            'category' => 'cultural-heritage',
            'image'    => 'editorial/tour-kandy',
            'gallery'  => ['editorial/tour-kandy', 'real/elephant-river-bath'],
            'title'    => [
                'en' => 'Kandy Cultural Tour',
                'de' => 'Kulturausflug nach Kandy',
                'ru' => 'Культурная экскурсия в Канди',
            ],
            'short'    => [
                'en' => 'Visit Sri Lanka’s historic hill capital, Kandy Lake and the revered Temple of the Sacred Tooth Relic.',
                'de' => 'Besuchen Sie die historische Königsstadt Kandy, den Kandy-See und den Zahntempel.',
                'ru' => 'Посетите древнюю горную столицу Шри-Ланки, озеро Канди и Храм Зуба Будды.',
            ],
            'overview' => [
                'en' => 'Set amidst emerald hills, Kandy is the cultural heart of Sri Lanka. Discover sacred Buddhist heritage, lakeside scenery and traditional Kandyan craftsmanship on a private excursion arranged by A S Ceylon Tours.',
                'de' => 'Eingebettet in grüne Hügel bildet Kandy das kulturelle Herz Sri Lankas. Erleben Sie bedeutendes buddhistisches Erbe, den malerischen See und traditionelle Handwerkskunst.',
                'ru' => 'Окружённый зелёными холмами Канди — культурное сердце Шри-Ланки. Познакомьтесь с буддийским наследием, видами озера и традициями региона в поездке от A S Ceylon Tours.',
            ],
            'highlights' => [
                'en' => [
                    'Visit the revered Temple of the Sacred Tooth Relic',
                    'Stroll beside scenic Kandy Lake surrounded by misty hills',
                    'Discover traditional Kandyan culture, arts and heritage',
                    'Can be combined with Dambulla, Sigiriya or hill-country routes',
                ],
                'de' => [
                    'Besuch des berühmten Tempels des Heiligen Zahns',
                    'Spaziergang am Kandy-See umgeben von grünen Hügeln',
                    'Einblicke in traditionelle Kultur und Handwerkskunst',
                    'Kombinierbar mit Dambulla, Sigiriya oder dem Hochland',
                ],
                'ru' => [
                    'Посещение знаменитого Храма Священного Зуба Будды',
                    'Прогулка у живописного озера Канди среди зелёных холмов',
                    'Знакомство с традиционной культурой и ремёслами региона',
                    'Можно объединить с Дамбуллой, Сигирией или горной частью острова',
                ],
            ],
            'seo_title' => [
                'en' => 'Kandy Cultural Tour Sri Lanka | A S Ceylon Tours',
                'de' => 'Kandy Kulturausflug Sri Lanka | A S Ceylon Tours',
                'ru' => 'Экскурсия в Канди, Шри-Ланка | A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Discover Kandy and the Temple of the Sacred Tooth Relic with A S Ceylon Tours. Private Sri Lanka cultural excursions.',
                'de' => 'Entdecken Sie Kandy und den Zahntempel mit A S Ceylon Tours. Individuelle Kulturausflüge auf Sri Lanka.',
                'ru' => 'Откройте Канди и Храм Зуба Будды с A S Ceylon Tours. Индивидуальные культурные экскурсии.',
            ],
        ],

        'dambulla' => [
            'category' => 'cultural-heritage',
            'image'    => 'editorial/tour-dambulla',
            'gallery'  => ['editorial/tour-dambulla', 'editorial/tour-sigiriya', 'editorial/tour-kandy'],
            'title'    => [
                'en' => 'Dambulla Cave Temple',
                'de' => 'Höhlentempel von Dambulla',
                'ru' => 'Пещерный храм Дамбулла',
            ],
            'short'    => [
                'en' => 'Explore the ancient rock cave sanctuaries, murals and statues of UNESCO-listed Dambulla.',
                'de' => 'Entdecken Sie die jahrhundertealten Felsenhöhlen, Wandmalereien und Statuen des UNESCO-Weltkulturerbes Dambulla.',
                'ru' => 'Исследуйте древние пещерные храмы, настенные росписи и статуи Дамбуллы (ЮНЕСКО).',
            ],
            'overview' => [
                'en' => 'Rising above the central plains, the Dambulla Royal Cave Temple complex is one of Sri Lanka’s most remarkable historic landmarks, filled with centuries-old Buddhist murals and serene rock sanctuaries.',
                'de' => 'Hoch über der zentralen Ebene gelegen, zählt der Höhlentempel von Dambulla mit seinen jahrhundertealten buddhistischen Wandmalereien und Statuen zu den beeindruckendsten Kulturstätten Sri Lankas.',
                'ru' => 'Возвышающийся над центральной равниной пещерный храм Дамбулла — один из самых впечатляющих исторических комплексов Шри-Ланки с древними росписями и статуями.',
            ],
            'highlights' => [
                'en' => [
                    'UNESCO World Heritage rock cave temple complex',
                    'Extensive historic murals and serene cave shrines',
                    'Panoramic views across Sri Lanka’s Cultural Triangle',
                    'Often combined with Sigiriya and Kandy',
                ],
                'de' => [
                    'UNESCO-Weltkulturerbe mit beeindruckenden Felsenhöhlen',
                    'Historische Wandmalereien und ruhige Tempelkammern',
                    'Weite Ausblicke über das kulturelle Dreieck Sri Lankas',
                    'Häufig kombiniert mit Sigiriya und Kandy',
                ],
                'ru' => [
                    'Пещерный храмовый комплекс из списка наследия ЮНЕСКО',
                    'Древние настенные росписи и умиротворённые святилища',
                    'Панорамные виды на Культурный треугольник Шри-Ланки',
                    'Удобно сочетать с Сигирией и Канди',
                ],
            ],
            'seo_title' => [
                'en' => 'Dambulla Cave Temple Tour Sri Lanka | A S Ceylon Tours',
                'de' => 'Dambulla Höhlentempel Tour Sri Lanka | A S Ceylon Tours',
                'ru' => 'Пещерный храм Дамбулла на Шри-Ланке | A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Visit the UNESCO-listed Dambulla Cave Temple as part of your Sri Lanka cultural journey with A S Ceylon Tours.',
                'de' => 'Besuchen Sie den UNESCO-Höhlentempel von Dambulla auf Ihrer Sri-Lanka-Reise mit A S Ceylon Tours.',
                'ru' => 'Посетите пещерный храм Дамбулла в рамках культурного маршрута по Шри-Ланке с A S Ceylon Tours.',
            ],
        ],

        'sigiriya' => [
            'category' => 'cultural-heritage',
            'image'    => 'editorial/tour-sigiriya',
            'gallery'  => ['editorial/tour-sigiriya', 'editorial/tour-kandy'],
            'title'    => [
                'en' => 'Sigiriya Rock Fortress',
                'de' => 'Felsenfestung Sigiriya',
                'ru' => 'Скальная крепость Сигирия',
            ],
            'short'    => [
                'en' => 'Ascend Sri Lanka’s iconic Lion Rock fortress surrounded by ancient water gardens and emerald jungle.',
                'de' => 'Erleben Sie die berühmte Felsenfestung Sigiriya inmitten historischer Wassergärten und tropischer Wälder.',
                'ru' => 'Поднимитесь на знаменитую Львиную скалу Сигирия среди древних садов и тропических джунглей.',
            ],
            'overview' => [
                'en' => 'Rising dramatically above the central forest canopy, Sigiriya is one of Sri Lanka’s most iconic landmarks. Often paired with Kandy and Dambulla, it showcases ancient royal engineering, terraced gardens and unforgettable summit views.',
                'de' => 'Spektakulär über den grünen Wäldern gelegen, gehört Sigiriya zu den eindrucksvollsten Wahrzeichen Sri Lankas. Oft kombiniert mit Kandy und Dambulla bietet der Löwenfelsen faszinierende Geschichte und weite Panoramen.',
                'ru' => 'Величественно возвышающаяся над джунглями Сигирия — один из главных символов Шри-Ланки. Часто объединяется с Канди и Дамбуллой, открывая древние водные сады и захватывающие виды с вершины.',
            ],
            'highlights' => [
                'en' => [
                    'Iconic UNESCO-listed ancient rock fortress',
                    'Landscaped royal water gardens and stone staircases',
                    'Sweeping 360-degree views over the central plains',
                    'Seamlessly paired with Dambulla & Kandy on cultural itineraries',
                ],
                'de' => [
                    'Berühmtes UNESCO-Weltkulturerbe im Herzen der Insel',
                    'Historische Wassergärten und beeindruckende Felsenarchitektur',
                    'Weite Rundumblicke über die grüne Ebene',
                    'Ideal kombinierbar mit Dambulla und Kandy',
                ],
                'ru' => [
                    'Знаменитая древняя крепость под охраной ЮНЕСКО',
                    'Древние королевские сады и каменные лестницы',
                    'Захватывающие панорамы на центральные равнины острова',
                    'Отлично сочетается с Дамбуллой и Канди',
                ],
            ],
            'seo_title' => [
                'en' => 'Sigiriya, Kandy & Dambulla Tour | A S Ceylon Tours',
                'de' => 'Sigiriya, Kandy & Dambulla Tour | A S Ceylon Tours',
                'ru' => 'Экскурсия в Сигирию, Канди и Дамбуллу | A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Explore Sigiriya Rock Fortress, Dambulla and Kandy with A S Ceylon Tours. Private Sri Lanka cultural excursions.',
                'de' => 'Entdecken Sie Sigiriya, Dambulla und Kandy mit A S Ceylon Tours. Individuelle Kulturausflüge auf Sri Lanka.',
                'ru' => 'Откройте Сигирию, Дамбуллу и Канди с A S Ceylon Tours. Индивидуальные культурные маршруты.',
            ],
        ],

        // D. Wildlife & Nature Experiences
        'yala-national-park' => [
            'category' => 'wildlife-nature',
            'image'    => 'editorial/tour-yala-safari',
            'gallery'  => ['editorial/tour-yala-safari', 'real/safari-jeep-guests', 'real/elephant-river-bath'],
            'title'    => [
                'en' => 'Yala National Park Safari',
                'de' => 'Yala-Nationalpark Safari',
                'ru' => 'Сафари в национальном парке Яла',
            ],
            'short'    => [
                'en' => 'Experience jeep safaris across Sri Lanka’s renowned dry-zone wilderness, lagoons and coastal scrubland.',
                'de' => 'Erleben Sie Jeep-Safaris durch die berühmte Wildnis, Lagunen und Trockenwälder des Yala-Nationalparks.',
                'ru' => 'Джип-сафари по знаменитым просторам, лагунам и саваннам национального парка Яла.',
            ],
            'overview' => [
                'en' => 'Yala National Park is Sri Lanka’s most celebrated wildlife sanctuary, home to diverse habitats ranging from rocky outcrops and dry forest to coastal lagoons. A S Ceylon Tours helps arrange your safari journey from Bentota.',
                'de' => 'Der Yala-Nationalpark ist Sri Lankas bekanntestes Wildschutzgebiet mit abwechslungsreichen Landschaften aus Trockenwald, Felsen und Küstenlagunen. A S Ceylon Tours organisiert Ihre Safari ab Bentota.',
                'ru' => 'Национальный парк Яла — самый известный заповедник Шри-Ланки с разнообразными ландшафтами от сухих лесов и скал до прибрежных лагун. A S Ceylon Tours организует поездку из Бентоты.',
            ],
            'highlights' => [
                'en' => [
                    'Explore one of Sri Lanka’s premier national parks by safari jeep',
                    'Diverse landscapes of scrub jungle, waterholes and coastal plains',
                    'Rich variety of wild animals and vibrant tropical birdlife',
                    'Tailored departure coordination from Bentota',
                ],
                'de' => [
                    'Erkundung eines der bekanntesten Nationalparks Sri Lankas im Safari-Jeep',
                    'Abwechslungsreiche Landschaften aus Buschwald, Wasserstellen und Küste',
                    'Vielfältige Tier- und farbenfrohe Vogelwelt in freier Natur',
                    'Individuell abgestimmte Organisation ab Bentota',
                ],
                'ru' => [
                    'Поездка на сафари-джипе по одному из главных парков Шри-Ланки',
                    'Разнообразные пейзажи: саванна, водопои и прибрежные равнины',
                    'Богатый животный мир и разнообразие тропических птиц',
                    'Удобная организация выезда из Бентоты',
                ],
            ],
            'seo_title' => [
                'en' => 'Yala National Park Safari Sri Lanka | A S Ceylon Tours',
                'de' => 'Yala-Nationalpark Safari Sri Lanka | A S Ceylon Tours',
                'ru' => 'Сафари в национальном парке Яла | A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Plan your Yala National Park wildlife safari in Sri Lanka with A S Ceylon Tours in Bentota. Support in English, German & Russian.',
                'de' => 'Planen Sie Ihre Yala-Nationalpark Safari auf Sri Lanka mit A S Ceylon Tours. Betreuung auf Deutsch, Englisch & Russisch.',
                'ru' => 'Сафари в национальном парке Яла на Шри-Ланке с A S Ceylon Tours. Поддержка на русском, английском и немецком.',
            ],
        ],

        'udawalawe-national-park' => [
            'category' => 'wildlife-nature',
            'image'    => 'real/safari-jeep-guests',
            'gallery'  => ['real/safari-jeep-guests', 'editorial/tour-yala-safari', 'real/elephant-river-bath'],
            'title'    => [
                'en' => 'Udawalawe National Park Safari',
                'de' => 'Udawalawe-Nationalpark Safari',
                'ru' => 'Сафари в национальном парке Удавалаве',
            ],
            'short'    => [
                'en' => 'Journey through open grasslands and reservoir shores famous for wild Sri Lankan elephants and birdlife.',
                'de' => 'Unterwegs durch weite Graslandschaften und am Stausee – bekannt für wilde Elefanten und artenreiche Vogelwelt.',
                'ru' => 'Открытые равнины и берега водохранилища, известные дикими шри-ланкийскими слонами и птицами.',
            ],
            'overview' => [
                'en' => 'Framed by southern hill ridges and a broad reservoir, Udawalawe National Park is prized for its open visibility and abundant wild elephant herds, water buffalo and raptors.',
                'de' => 'Umgeben von Hügeln und einem weitläufigen Stausee begeistert der Udawalawe-Nationalpark mit freier Sicht auf wilde Elefantenherden, Wasserbüffel und Greifvögel.',
                'ru' => 'Окружённый южными холмами и широким водохранилищем, парк Удавалаве особенно ценят за открытые ландшафты, стада диких слонов и богатый мир птиц.',
            ],
            'highlights' => [
                'en' => [
                    'Open savanna-like terrain with scenic mountain backdrops',
                    'Renowned sanctuary for wild Sri Lankan elephants',
                    'Scenic reservoir shoreline rich in birdlife',
                    'Comfortable wildlife excursion from Bentota or en route to the hills',
                ],
                'de' => [
                    'Weite, offene Parklandschaft vor malerischer Bergkulisse',
                    'Bekanntes Schutzgebiet für wilde sri-lankische Elefanten',
                    'Vogelreiche Uferlandschaften rund um den Stausee',
                    'Ideal als Tagesausflug ab Bentota oder auf dem Weg ins Hochland',
                ],
                'ru' => [
                    'Открытые саванные просторы на фоне живописных гор',
                    'Известный заповедник диких шри-ланкийских слонов',
                    'Живописные берега водохранилища с множеством птиц',
                    'Удобная поездка из Бентоты или по пути в горную часть острова',
                ],
            ],
            'seo_title' => [
                'en' => 'Udawalawe National Park Safari | A S Ceylon Tours',
                'de' => 'Udawalawe-Nationalpark Safari | A S Ceylon Tours',
                'ru' => 'Сафари в национальном парке Удавалаве | A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Discover Udawalawe National Park’s open grasslands and wild elephants with A S Ceylon Tours in Sri Lanka.',
                'de' => 'Entdecken Sie den Udawalawe-Nationalpark und wilde Elefanten mit A S Ceylon Tours auf Sri Lanka.',
                'ru' => 'Сафари в парке Удавалаве на Шри-Ланке с A S Ceylon Tours — открытые равнины и дикие слоны.',
            ],
        ],

        'sinharaja-rain-forest' => [
            'category' => 'wildlife-nature',
            'image'    => 'editorial/tour-sinharaja',
            'gallery'  => ['editorial/tour-sinharaja', 'real/waterfall-sri-lanka', 'real/bentota-lizard', 'real/bentota-monkeys'],
            'title'    => [
                'en' => 'Sinharaja Rain Forest',
                'de' => 'Sinharaja-Regenwald',
                'ru' => 'Дождевой лес Синхараджа',
            ],
            'short'    => [
                'en' => 'Step beneath the emerald canopy of Sri Lanka’s UNESCO-listed lowland rainforest, waterfalls and endemic flora.',
                'de' => 'Wandern Sie unter dem grünen Blätterdach des UNESCO-Regenwaldes mit Wasserfällen und seltener Flora.',
                'ru' => 'Прогулка под зелёным пологом тропического леса ЮНЕСКО, среди водопадов и эндемичной флоры.',
            ],
            'overview' => [
                'en' => 'A UNESCO World Heritage site and biosphere reserve, Sinharaja Rain Forest preserves Sri Lanka’s rich lowland tropical jungle, clear mountain streams, cascades and remarkable biodiversity.',
                'de' => 'Als UNESCO-Weltnaturerbe bewahrt der Sinharaja-Regenwald den ursprünglichen Tiefland-Regenwald Sri Lankas mit klaren Bächen, Wasserfällen und außergewöhnlicher Artenvielfalt.',
                'ru' => 'Объект Всемирного природного наследия ЮНЕСКО: дождевой лес Синхараджа хранит нетронутые тропические джунгли, горные ручьи, водопады и уникальное биоразнообразие.',
            ],
            'highlights' => [
                'en' => [
                    'UNESCO World Heritage tropical rainforest reserve',
                    'Forest trails leading past clear streams and waterfalls',
                    'Home to rich endemic flora, reptiles and forest birds',
                    'Refreshing nature escape reachable from Bentota',
                ],
                'de' => [
                    'UNESCO-Weltnaturerbe im ursprünglichen Tropenwald',
                    'Waldpfade vorbei an klaren Bächen und Wasserfällen',
                    'Heimat seltener Pflanzen, Reptilien und Waldvögel',
                    'Erfrischender Naturausflug ab Bentota',
                ],
                'ru' => [
                    'Заповедный тропический лес из списка наследия ЮНЕСКО',
                    'Лесные тропы к прозрачным ручьям и водопадам',
                    'Богатая эндемичная флора, рептилии и лесные птицы',
                    'Освежающая природная экскурсия из Бентоты',
                ],
            ],
            'seo_title' => [
                'en' => 'Sinharaja Rain Forest Tour Sri Lanka | A S Ceylon Tours',
                'de' => 'Sinharaja-Regenwald Tour Sri Lanka | A S Ceylon Tours',
                'ru' => 'Экскурсия в дождевой лес Синхараджа | A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Explore Sri Lanka’s UNESCO Sinharaja Rain Forest with A S Ceylon Tours. Waterfalls, emerald canopy and nature trails.',
                'de' => 'Entdecken Sie den UNESCO-Regenwald Sinharaja mit A S Ceylon Tours. Naturpfade, Wasserfälle und Artenvielfalt.',
                'ru' => 'Поездка в тропический лес Синхараджа (ЮНЕСКО) с A S Ceylon Tours.',
            ],
        ],

        // E. Hill Country Experiences
        'nuwara-eliya' => [
            'category' => 'hill-country',
            'image'    => 'editorial/tour-kandy',
            'gallery'  => ['editorial/tour-kandy', 'real/waterfall-sri-lanka'],
            'title'    => [
                'en' => 'Nuwara Eliya Hill Country',
                'de' => 'Hochland von Nuwara Eliya',
                'ru' => 'Горный курорт Нувара-Элия',
            ],
            'short'    => [
                'en' => 'Breathe cool mountain air among rolling Ceylon tea estates, misty valleys and cascading waterfalls.',
                'de' => 'Genießen Sie kühle Bergluft zwischen endlosen Ceylon-Teeplantagen, nebligen Tälern und Wasserfällen.',
                'ru' => 'Прохладный горный воздух, изумрудные чайные плантации Цейлона, туманные долины и водопады.',
            ],
            'overview' => [
                'en' => 'Nestled high in Sri Lanka’s central highlands, Nuwara Eliya offers a refreshing contrast to the warm southern coast — famous for emerald tea estates, mountain waterfalls and cool highland scenery.',
                'de' => 'Hoch im zentralen Hochland Sri Lankas gelegen, bietet Nuwara Eliya einen erfrischenden Kontrast zur warmen Südküste – geprägt von smaragdgrünen Teeplantagen, Wasserfällen und kühler Bergluft.',
                'ru' => 'Расположенная высоко в горах Нувара-Элия дарит освежающий контраст после тёплого побережья — здесь вас ждут зелёные чайные плантации, водопады и горные пейзажи.',
            ],
            'highlights' => [
                'en' => [
                    'Scenic drives through rolling Ceylon tea plantations',
                    'Cool highland climate and misty mountain viewpoints',
                    'Cascading waterfalls along the highland roads',
                    'Often combined with Ella on multi-stop hill-country journeys',
                ],
                'de' => [
                    'Malerische Fahrten durch weitläufige Ceylon-Teeplantagen',
                    'Angenehm kühles Hochlandklima und weite Aussichtspunkte',
                    'Beeindruckende Wasserfälle entlang der Bergstraßen',
                    'Wunderbar kombinierbar mit Ella im Hochland',
                ],
                'ru' => [
                    'Живописные дороги среди бескрайних цейлонских чайных плантаций',
                    'Прохладный горный климат и смотровые площадки в облаках',
                    'Горные водопады по пути маршрута',
                    'Отлично сочетается с поездкой в Эллу',
                ],
            ],
            'seo_title' => [
                'en' => 'Nuwara Eliya & Ella Hill Country Tour | A S Ceylon Tours',
                'de' => 'Nuwara Eliya & Ella Hochland-Tour | A S Ceylon Tours',
                'ru' => 'Горный тур в Нувара-Элию и Эллу | A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Discover Nuwara Eliya’s tea plantations, waterfalls and cool mountain air with A S Ceylon Tours in Sri Lanka.',
                'de' => 'Entdecken Sie die Teeplantagen, Wasserfälle und Berglandschaften von Nuwara Eliya mit A S Ceylon Tours.',
                'ru' => 'Чайные плантации, водопады и горные долины Нувара-Элии с A S Ceylon Tours.',
            ],
        ],

        'ella' => [
            'category' => 'hill-country',
            'image'    => 'editorial/tour-ella',
            'gallery'  => ['editorial/tour-ella', 'real/waterfall-sri-lanka', 'editorial/tour-kandy'],
            'title'    => [
                'en' => 'Ella Scenic Highlands',
                'de' => 'Hochland von Ella',
                'ru' => 'Живописная Элла',
            ],
            'short'    => [
                'en' => 'Take in dramatic mountain gaps, lush green ridges, waterfalls and laid-back hill-country charm in Ella.',
                'de' => 'Erleben Sie dramatische Bergpanoramen, grüne Hügelketten, Wasserfälle und die entspannte Atmosphäre von Ella.',
                'ru' => 'Впечатляющие горные ущелья, зелёные хребты, водопады и уютная атмосфера горной Эллы.',
            ],
            'overview' => [
                'en' => 'Ella is beloved by international travellers for its sweeping valley vistas, scenic hillside walks, tea-covered slopes and iconic highland atmosphere. Easily paired with Nuwara Eliya or southern national parks.',
                'de' => 'Ella begeistert Reisende aus aller Welt mit weiten Talblicken, grünen Teehängen, Wasserfällen und einer entspannten Bergatmosphäre – ideal kombinierbar mit Nuwara Eliya oder den Nationalparks.',
                'ru' => 'Элла любима путешественниками со всего мира за захватывающие виды долин, зелёные склоны, водопады и расслабленную горную атмосферу. Удобно совмещать с Нувара-Элией или нацпарками.',
            ],
            'highlights' => [
                'en' => [
                    'Panoramic highland views across valleys and tea-covered peaks',
                    'Scenic waterfalls and mountain photo viewpoints',
                    'Relaxed hill-country village atmosphere',
                    'Easily combined with Nuwara Eliya, Udawalawe or Yala',
                ],
                'de' => [
                    'Beeindruckende Ausblicke über Täler und grüne Bergrücken',
                    'Malerische Wasserfälle und traumhafte Fotomotive',
                    'Entspanntes Flair im Herzen des Hochlands',
                    'Gut kombinierbar mit Nuwara Eliya, Udawalawe oder Yala',
                ],
                'ru' => [
                    'Панорамные виды на горные долины и зелёные вершины',
                    'Живописные водопады и видовые точки',
                    'Уютная атмосфера горного городка',
                    'Легко объединить с Нувара-Элией, Удавалаве или Ялой',
                ],
            ],
            'seo_title' => [
                'en' => 'Ella & Nuwara Eliya Tour Sri Lanka | A S Ceylon Tours',
                'de' => 'Ella & Nuwara Eliya Tour Sri Lanka | A S Ceylon Tours',
                'ru' => 'Экскурсия в Эллу и Нувара-Элию | A S Ceylon Tours',
            ],
            'seo_desc' => [
                'en' => 'Explore Ella’s mountain vistas, waterfalls and lush hill country with A S Ceylon Tours in Sri Lanka.',
                'de' => 'Erleben Sie die Bergpanoramen, Wasserfälle und Teehügel von Ella mit A S Ceylon Tours.',
                'ru' => 'Горные панорамы, водопады и зелёные долины Эллы с A S Ceylon Tours.',
            ],
        ],
    ],
];
