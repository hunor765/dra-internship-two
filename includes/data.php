<?php
/**
 * Dummy data store for the "Volt & Vector" consumer electronics shop.
 *
 * Everything here is fictional. No database is used — this file is the
 * single source of truth for categories, products and product variants.
 *
 * Product shape follows the GA4 ecommerce "item" convention so it maps
 * cleanly onto the dataLayer (item_id, item_name, item_brand, price, etc.).
 */

$STORE = [
    'name'     => 'Volt & Vector',
    'currency' => 'USD',
    'icon'     => '💻',
];

/* ---------------------------------------------------------------------------
 * Categories
 * ------------------------------------------------------------------------ */
$CATEGORIES = [
    'laptops-computers' => [
        'id'    => 'laptops-computers',
        'name'  => 'Laptops & Computers',
        'blurb' => 'Ultrabooks, mini desktops and sharp displays for work and play.',
        'color' => '#2563eb',
        'icon'  => '💻',
    ],
    'phones-tablets' => [
        'id'    => 'phones-tablets',
        'name'  => 'Phones & Tablets',
        'blurb' => 'Flagship-grade phones, tablets and wearables that keep up with you.',
        'color' => '#7c3aed',
        'icon'  => '📱',
    ],
    'audio-headphones' => [
        'id'    => 'audio-headphones',
        'name'  => 'Audio & Headphones',
        'blurb' => 'Noise-cancelling cans, true-wireless buds and speakers that punch.',
        'color' => '#0891b2',
        'icon'  => '🎧',
    ],
    'accessories-peripherals' => [
        'id'    => 'accessories-peripherals',
        'name'  => 'Accessories & Peripherals',
        'blurb' => 'Keyboards, mice, hubs and cables — the glue that ties a setup together.',
        'color' => '#475569',
        'icon'  => '⌨️',
    ],
];

/* ---------------------------------------------------------------------------
 * Products
 *
 * "variants" is an optional list of selectable options. When present the
 * product page renders a variant selector and the chosen variant name is
 * sent to GA4 as item_variant.
 * ------------------------------------------------------------------------ */
$PRODUCTS = [
    /* ---- Laptops & Computers ------------------------------------------ */
    'SKU-LAP-001' => [
        'id'       => 'SKU-LAP-001',
        'name'     => 'Aurora 14 Ultrabook',
        'brand'    => 'Volt & Vector',
        'category' => 'laptops-computers',
        'price'    => 1099.00,
        'rating'   => 4.8,
        'desc'     => 'A featherweight 14" ultrabook with an all-day battery and a fanless design. Fictional silicon, entirely imaginary benchmarks, zero bloatware.',
        'variants' => [
            ['id' => '512gb', 'name' => '512GB SSD'],
            ['id' => '1tb',   'name' => '1TB SSD'],
            ['id' => '2tb',   'name' => '2TB SSD'],
        ],
        'options' => [
            ['id' => 'memory', 'label' => 'Memory', 'choices' => [
                ['id' => '16', 'name' => '16GB RAM', 'price' => 0],
                ['id' => '32', 'name' => '32GB RAM', 'price' => 150.00],
                ['id' => '64', 'name' => '64GB RAM', 'price' => 400.00],
            ]],
            ['id' => 'warranty', 'label' => 'Warranty', 'choices' => [
                ['id' => '1yr', 'name' => '1-year standard',   'price' => 0],
                ['id' => '3yr', 'name' => '3-year extended',    'price' => 99.00],
            ]],
        ],
    ],
    'SKU-DSK-002' => [
        'id'       => 'SKU-DSK-002',
        'name'     => 'Vector Mini Desktop PC',
        'brand'    => 'Volt & Vector',
        'category' => 'laptops-computers',
        'price'    => 749.00,
        'rating'   => 4.6,
        'desc'     => 'A palm-sized desktop that hides serious (make-believe) horsepower. Whisper-quiet and dressed for a tidy desk.',
        'variants' => [],
    ],
    'SKU-MON-003' => [
        'id'       => 'SKU-MON-003',
        'name'     => '27" 4K IPS Monitor',
        'brand'    => 'Volt & Vector',
        'category' => 'laptops-computers',
        'price'    => 329.00,
        'rating'   => 4.7,
        'desc'     => 'A colour-accurate 27" 4K IPS panel with slim bezels and USB-C passthrough. Factory-calibrated in our pretend lab.',
        'variants' => [
            ['id' => 'stand', 'name' => 'Standard Stand'],
            ['id' => 'arm',   'name' => 'Ergo Arm Mount'],
        ],
        'options' => [
            ['id' => 'refresh', 'label' => 'Refresh rate', 'choices' => [
                ['id' => '60',  'name' => '60Hz',  'price' => 0],
                ['id' => '144', 'name' => '144Hz', 'price' => 40.00],
            ]],
            ['id' => 'cables', 'label' => 'Cable pack', 'choices' => [
                ['id' => 'none',  'name' => 'No extra cables',   'price' => 0],
                ['id' => 'bundle', 'name' => '+ HDMI & DP pack',  'price' => 12.00],
            ]],
        ],
    ],

    /* ---- Phones & Tablets --------------------------------------------- */
    'SKU-PHN-004' => [
        'id'       => 'SKU-PHN-004',
        'name'     => 'Halcyon X5 Smartphone',
        'brand'    => 'Halcyon',
        'category' => 'phones-tablets',
        'price'    => 699.00,
        'rating'   => 4.7,
        'desc'     => 'A flagship-feel phone with a bright OLED, triple camera and a battery that laughs at a full day. Ships with an imaginary case.',
        'variants' => [
            ['id' => '128gb', 'name' => '128GB'],
            ['id' => '256gb', 'name' => '256GB'],
            ['id' => '512gb', 'name' => '512GB'],
        ],
        'options' => [
            ['id' => 'protection', 'label' => 'Protection', 'choices' => [
                ['id' => 'none',   'name' => 'No extras',              'price' => 0],
                ['id' => 'bundle', 'name' => '+ Case & screen guard',  'price' => 29.00],
            ]],
            ['id' => 'care', 'label' => 'Care plan', 'choices' => [
                ['id' => 'none', 'name' => 'No care plan',   'price' => 0],
                ['id' => '2yr',  'name' => '+ 2-year care',    'price' => 79.00],
            ]],
        ],
    ],
    'SKU-TAB-005' => [
        'id'       => 'SKU-TAB-005',
        'name'     => 'Halcyon Tab S Tablet',
        'brand'    => 'Halcyon',
        'category' => 'phones-tablets',
        'price'    => 459.00,
        'rating'   => 4.5,
        'desc'     => 'An 11" laminated-display tablet that doubles as a sketchpad and a movie screen. Stylus sold separately (in our imagination).',
        'variants' => [
            ['id' => 'wifi',   'name' => 'Wi-Fi'],
            ['id' => 'wifi5g', 'name' => 'Wi-Fi + 5G'],
        ],
    ],
    'SKU-WCH-006' => [
        'id'       => 'SKU-WCH-006',
        'name'     => 'Halcyon Pulse Smartwatch',
        'brand'    => 'Halcyon',
        'category' => 'phones-tablets',
        'price'    => 199.00,
        'rating'   => 4.4,
        'desc'     => 'A lightweight fitness watch tracking (fictional) heart-rate, sleep and 40+ workouts. Seven-day battery, always-on display.',
        'variants' => [],
    ],

    /* ---- Audio & Headphones ------------------------------------------- */
    'SKU-HPN-007' => [
        'id'       => 'SKU-HPN-007',
        'name'     => 'Sonik NC700 Headphones',
        'brand'    => 'Sonik',
        'category' => 'audio-headphones',
        'price'    => 249.00,
        'rating'   => 4.8,
        'desc'     => 'Over-ear active noise-cancelling headphones with plush memory-foam cups and 30-hour battery. Silence, on demand.',
        'variants' => [
            ['id' => 'black', 'name' => 'Midnight Black'],
            ['id' => 'white', 'name' => 'Arctic White'],
        ],
        'options' => [
            ['id' => 'engraving', 'label' => 'Engraving', 'choices' => [
                ['id' => 'none',     'name' => 'No engraving', 'price' => 0],
                ['id' => 'initials', 'name' => 'Initials',     'price' => 8.00],
            ]],
            ['id' => 'case', 'label' => 'Carry case', 'choices' => [
                ['id' => 'soft', 'name' => 'Soft pouch',        'price' => 0],
                ['id' => 'hard', 'name' => '+ Hard travel case',  'price' => 15.00],
            ]],
        ],
    ],
    'SKU-EAR-008' => [
        'id'       => 'SKU-EAR-008',
        'name'     => 'Sonik AirBuds Pro',
        'brand'    => 'Sonik',
        'category' => 'audio-headphones',
        'price'    => 129.00,
        'rating'   => 4.6,
        'desc'     => 'True-wireless earbuds with adaptive ANC and a pocketable charging case. Sweat-resistant for imaginary workouts.',
        'variants' => [],
    ],
    'SKU-SPK-009' => [
        'id'       => 'SKU-SPK-009',
        'name'     => 'Sonik Boom Bluetooth Speaker',
        'brand'    => 'Sonik',
        'category' => 'audio-headphones',
        'price'    => 89.00,
        'rating'   => 4.5,
        'desc'     => 'A rugged, water-resistant speaker with room-filling sound and a 20-hour charge. Pair two for pretend stereo.',
        'variants' => [
            ['id' => 'graphite', 'name' => 'Graphite'],
            ['id' => 'coral',    'name' => 'Coral'],
        ],
    ],

    /* ---- Accessories & Peripherals ------------------------------------ */
    'SKU-KBD-010' => [
        'id'       => 'SKU-KBD-010',
        'name'     => 'Corevo Mechanical Keyboard',
        'brand'    => 'Corevo',
        'category' => 'accessories-peripherals',
        'price'    => 119.00,
        'rating'   => 4.7,
        'desc'     => 'A hot-swappable mechanical keyboard with PBT keycaps and per-key RGB. Types like a dream, sounds like a treat.',
        'variants' => [
            ['id' => 'red',   'name' => 'Red (Linear)'],
            ['id' => 'brown', 'name' => 'Brown (Tactile)'],
            ['id' => 'blue',  'name' => 'Blue (Clicky)'],
        ],
        'options' => [
            ['id' => 'keycaps', 'label' => 'Keycaps', 'choices' => [
                ['id' => 'standard', 'name' => 'Standard PBT',  'price' => 0],
                ['id' => 'premium',  'name' => 'Premium doubleshot', 'price' => 25.00],
            ]],
            ['id' => 'wristrest', 'label' => 'Wrist rest', 'choices' => [
                ['id' => 'none', 'name' => 'No wrist rest',    'price' => 0],
                ['id' => 'wood', 'name' => '+ Walnut wrist rest', 'price' => 19.00],
            ]],
        ],
    ],
    'SKU-MOU-011' => [
        'id'       => 'SKU-MOU-011',
        'name'     => 'Corevo Wireless Mouse',
        'brand'    => 'Corevo',
        'category' => 'accessories-peripherals',
        'price'    => 39.00,
        'rating'   => 4.5,
        'desc'     => 'A silent-click wireless mouse with a precise sensor and a two-month (imaginary) battery. Comfortable for all-day scrolling.',
        'variants' => [],
    ],
    'SKU-HUB-012' => [
        'id'       => 'SKU-HUB-012',
        'name'     => 'Corevo 7-in-1 USB-C Hub',
        'brand'    => 'Corevo',
        'category' => 'accessories-peripherals',
        'price'    => 54.00,
        'rating'   => 4.4,
        'desc'     => 'Turn one USB-C port into HDMI, USB-A, SD and pass-through charging. Aluminium shell that stays cool under (pretend) load.',
        'variants' => [],
    ],
];

/* ---------------------------------------------------------------------------
 * Coupon / promo codes (advanced ecommerce).
 *
 * Applied on the cart; the code + discount ride through begin_checkout,
 * add_shipping_info, add_payment_info and purchase as the GA4 `coupon` param,
 * and the discount reduces the order value.
 * ------------------------------------------------------------------------ */
$COUPONS = [
    'VOLT10' => ['code' => 'VOLT10', 'type' => 'percent', 'amount' => 10,    'label' => '10% off your order'],
    'TECH20' => ['code' => 'TECH20', 'type' => 'fixed',   'amount' => 20.00, 'label' => '$20 off your order'],
];

/* ---------------------------------------------------------------------------
 * Promotions (used for view_promotion / select_promotion events)
 * ------------------------------------------------------------------------ */
$PROMOTIONS = [
    [
        'promotion_id'   => 'PROMO_SUMMER25',
        'promotion_name' => 'Summer Tech Sale',
        'creative_name'  => 'hero_banner',
        'creative_slot'  => 'homepage_hero',
    ],
];

/* ---------------------------------------------------------------------------
 * Product personalization quiz (quiz.php)
 *
 * Four questions; on completion the client picks a random handful of products
 * from the catalog as "recommendations" and fires quiz_complete +
 * view_item_list. The answers themselves don't filter — the match is random.
 * ------------------------------------------------------------------------ */
$QUIZ = [
    'id'               => 'tech_finder',
    'nav_label'        => 'Tech finder',
    'title'            => 'Find your next gadget',
    'intro'            => 'Answer four quick questions and we\'ll pull a few things from the shop that could be a good fit.',
    'result_list_id'   => 'quiz_recommendations',
    'result_list_name' => 'Quiz Recommendations',
    'result_count'     => 3,
    'questions'        => [
        ['id' => 'use',      'q' => 'What are you shopping for?',   'a' => ['Work & productivity', 'Gaming', 'Everyday carry', 'A gift']],
        ['id' => 'priority', 'q' => 'What matters most?',           'a' => ['Raw performance', 'Battery life', 'Portability', 'Price']],
        ['id' => 'level',    'q' => 'Which describes you?',         'a' => ['Power user', 'Casual user', 'Creative pro', 'Just getting started']],
        ['id' => 'budget',   'q' => 'Your budget?',                 'a' => ['Under $100', '$100–$500', '$500–$1000', 'Sky\'s the limit']],
    ],
];

/* ---------------------------------------------------------------------------
 * Contact details (contact.php)
 * ------------------------------------------------------------------------ */
$CONTACT = [
    'email'    => 'support@voltandvector.example',
    'phone'    => '+1 415 555 0142',
    'hours'    => 'Mon–Sat, 8am–8pm (PT)',
    'address'  => "Volt & Vector Inc.\n900 Circuit Avenue, Suite 400\nSan Vero, CA 94107\nUnited States",
    'subjects' => [
        'Order enquiry',
        'Technical support',
        'Warranty & repairs',
        'Business & bulk orders',
        'Something else',
    ],
];

/* ---------------------------------------------------------------------------
 * Newsletter block (footer + inline placements)
 * ------------------------------------------------------------------------ */
$NEWSLETTER = [
    'heading' => 'The good stuff, before it sells out',
    'blurb'   => 'Restock alerts, honest benchmarks and a heads-up on price drops. Roughly twice a month, never more.',
];

/* ---------------------------------------------------------------------------
 * Blog
 * ------------------------------------------------------------------------ */
$BLOG_META = [
    'title' => 'The Test Bench',
    'intro' => 'We take the gear apart, run it too hard, and write down what actually happened. No sponsored superlatives.',
];

$BLOG_POSTS = [
    'laptop-buying-guide' => [
        'slug'      => 'laptop-buying-guide',
        'title'     => 'How much laptop do you actually need?',
        'excerpt'   => 'Most people overspend on the CPU and underspend on the screen and the RAM. Here is where the money is genuinely worth it.',
        'author'    => 'Priya Raghunathan',
        'date'      => '9 March 2026',
        'category'  => 'Buying guides',
        'read_time' => 7,
        'icon'      => '💻',
        'color'     => '#2563eb',
        'body'      => [
            ['type' => 'p',  'text' => 'Every spec sheet is designed to sell you the processor, because the processor is the number that sounds most like progress. It is also, for most people, the component that matters least.'],
            ['type' => 'h2', 'text' => 'RAM is the upgrade you will actually feel'],
            ['type' => 'p',  'text' => 'Sixteen gigabytes is the current floor for anyone who keeps more than a dozen browser tabs open, and almost nobody keeps fewer than a dozen browser tabs open. Going from 8GB to 16GB will transform a machine. Going from a fast chip to a slightly faster chip will not.'],
            ['type' => 'p',  'text' => 'Check whether the RAM is soldered before you buy. On most thin laptops it is, which means the number you choose at checkout is the number you live with for the life of the machine.'],
            ['type' => 'h2', 'text' => 'You look at the screen for eight hours a day'],
            ['type' => 'p',  'text' => 'A dim, low-contrast panel makes a fast laptop feel cheap every single day you own it. Aim for 400 nits and full sRGB coverage. This is the single upgrade people thank us for most often, and the one they were least planning to make.'],
            ['type' => 'quote', 'text' => 'Nobody has ever finished a workday and thought: I wish this thing had 200 more megahertz.'],
            ['type' => 'h2', 'text' => 'When the CPU does matter'],
            ['type' => 'p',  'text' => 'Video encoding, large compiles and 3D work are genuinely CPU-bound, and if that is your job then buy the fast chip without guilt. If your heaviest task is a spreadsheet and forty tabs, the mid-tier chip has been enough for about four years now.'],
            ['type' => 'h2', 'text' => 'The boring advice'],
            ['type' => 'p',  'text' => 'Spend on RAM, the screen and the keyboard. Save on the processor. Buy the bigger SSD, because it is the one thing you cannot fix later with an external box and a shrug.'],
        ],
    ],
    'mechanical-keyboards' => [
        'slug'      => 'mechanical-keyboards',
        'title'     => 'Mechanical keyboards, explained without the cult',
        'excerpt'   => 'Linear, tactile or clicky — what the switch names mean, and how to pick one without falling down a very expensive hole.',
        'author'    => 'Marcus Oyelaran',
        'date'      => '21 February 2026',
        'category'  => 'Peripherals',
        'read_time' => 5,
        'icon'      => '⌨️',
        'color'     => '#475569',
        'body'      => [
            ['type' => 'p',  'text' => 'The mechanical keyboard community is welcoming, deeply knowledgeable, and completely incapable of giving a short answer. So here is the short answer.'],
            ['type' => 'h2', 'text' => 'There are three kinds of switch'],
            ['type' => 'p',  'text' => 'Linear switches go straight down with no bump. Tactile switches have a small bump partway down so you feel the moment the key registers. Clicky switches have that bump plus an audible click, and will make you unpopular in a shared office within roughly one week.'],
            ['type' => 'p',  'text' => 'That is genuinely it. Everything else — the springs, the lubing, the forty-dollar keycaps — is refinement on top of that one choice.'],
            ['type' => 'h2', 'text' => 'Which should you buy?'],
            ['type' => 'p',  'text' => 'If you mostly type, get tactile. The feedback reduces the force you use, and your hands will thank you at 5pm. If you mostly game, get linear, because the smooth travel is faster for rapid repeats. If you live alone and want to enjoy yourself, get clicky.'],
            ['type' => 'quote', 'text' => 'Buy a switch tester for eight dollars before you buy a keyboard for a hundred and eighty. It is the cheapest mistake you will ever avoid.'],
            ['type' => 'h2', 'text' => 'The upgrade nobody mentions'],
            ['type' => 'p',  'text' => 'A wrist rest and the right keyboard height will do more for your comfort than any switch. The best keyboard in the world, at the wrong angle, is still the wrong keyboard.'],
        ],
    ],
    'headphone-anc' => [
        'slug'      => 'headphone-anc',
        'title'     => 'What noise cancelling can and cannot do',
        'excerpt'   => 'It is brilliant on a plane and nearly useless against the person talking next to you. Here is the physics, briefly.',
        'author'    => 'Priya Raghunathan',
        'date'      => '6 February 2026',
        'category'  => 'Audio',
        'read_time' => 4,
        'icon'      => '🎧',
        'color'     => '#0891b2',
        'body'      => [
            ['type' => 'p',  'text' => 'Customers return noise-cancelling headphones for one reason more than any other: they bought them to block out an open-plan office, and they do not block out an open-plan office. The headphones are working perfectly. The expectation was wrong.'],
            ['type' => 'h2', 'text' => 'It works by prediction'],
            ['type' => 'p',  'text' => 'Active noise cancelling listens to incoming sound and plays the exact opposite waveform back at you. To do that it has to predict what the sound will do next, which is straightforward for a steady, low-frequency drone and nearly impossible for something irregular.'],
            ['type' => 'h2', 'text' => 'Which is why engines vanish and speech does not'],
            ['type' => 'p',  'text' => 'A jet engine, a train, an air conditioner, a bus — all constant, all low, all predictable, all gone. A colleague explaining their weekend is sudden, mid-range and unpredictable. The chip cannot see it coming, so it cannot cancel it.'],
            ['type' => 'quote', 'text' => 'ANC cancels drones. If you want to cancel humans, you want isolation, and isolation is a physical seal — not a chip.'],
            ['type' => 'h2', 'text' => 'What to buy for an office'],
            ['type' => 'p',  'text' => 'Closed-back over-ears with a good clamp, or well-fitted in-ears with foam tips. The passive seal is doing the real work against voices. Treat the ANC as a pleasant bonus for your commute rather than the feature you are paying for.'],
        ],
    ],
    'ssd-vs-hdd' => [
        'slug'      => 'ssd-vs-hdd',
        'title'     => 'Your slow computer is almost certainly the drive',
        'excerpt'   => 'Before you replace the whole machine, check what it is booting from. A £45 part often buys you three more years.',
        'author'    => 'Marcus Oyelaran',
        'date'      => '15 January 2026',
        'category'  => 'Upgrades',
        'read_time' => 4,
        'icon'      => '🖥️',
        'color'     => '#7c3aed',
        'body'      => [
            ['type' => 'p',  'text' => 'People bring us six-year-old laptops and ask which new one to buy. About half the time we hand the old one back with a different drive in it and they never come back.'],
            ['type' => 'h2', 'text' => 'The gap is not small'],
            ['type' => 'p',  'text' => 'A spinning hard disk physically moves an arm to find your data. A solid-state drive does not move at all. The difference in random read speed is not fifty percent — it is a factor of a hundred or more, and random reads are exactly what booting and opening apps consist of.'],
            ['type' => 'h2', 'text' => 'How to tell what you have'],
            ['type' => 'p',  'text' => 'If the machine makes a faint whirring sound when it wakes up, or if it takes more than thirty seconds to reach a usable desktop, you almost certainly have a spinning disk. Anything sold before about 2017 at the budget end shipped with one as standard.'],
            ['type' => 'quote', 'text' => 'The cheapest fast computer is usually the slow one you already own.'],
            ['type' => 'h2', 'text' => 'When it really is time to replace'],
            ['type' => 'p',  'text' => 'If the machine is already on an SSD and still crawling, then yes — the drive is not your problem, and it is a fair moment to start shopping. Check the easy thing first, though. It costs an afternoon and it is free to find out.'],
        ],
    ],
];

/* ---------------------------------------------------------------------------
 * Store locations
 * ------------------------------------------------------------------------ */
$LOCATIONS = [
    'san-vero-flagship' => [
        'id'          => 'san-vero-flagship',
        'name'        => 'San Vero Flagship',
        'city'        => 'San Vero',
        'country'     => 'United States',
        'address'     => '900 Circuit Avenue',
        'phone'       => '+1 415 555 0142',
        'hours_short' => 'Open daily · 10am–8pm',
        'flagship'    => true,
        'icon'        => '⚡',
        'color'       => '#2563eb',
        'blurb'       => 'Three floors, a full repair bar, and a listening room that is properly treated rather than just carpeted. Every laptop on the floor is powered on and unlocked — go and actually type on them.',
        'services'    => [
            'Walk-in repair bar, no appointment',
            'Treated listening room for headphones',
            'Data migration while you wait',
            'Trade-in valuation on the spot',
            'Free workshops most Saturdays',
        ],
        'hours'       => [
            'Monday'    => '10:00 – 20:00',
            'Tuesday'   => '10:00 – 20:00',
            'Wednesday' => '10:00 – 20:00',
            'Thursday'  => '10:00 – 21:00',
            'Friday'    => '10:00 – 21:00',
            'Saturday'  => '10:00 – 20:00',
            'Sunday'    => '11:00 – 18:00',
        ],
    ],
    'northgate-tech' => [
        'id'          => 'northgate-tech',
        'name'        => 'Northgate Tech Hub',
        'city'        => 'Northgate',
        'country'     => 'United States',
        'address'     => '12 Anode Row',
        'phone'       => '+1 206 555 0198',
        'hours_short' => 'Mon–Sat · 9am–7pm',
        'flagship'    => false,
        'icon'        => '🔌',
        'color'       => '#0891b2',
        'blurb'       => 'Our business-focused store. Bulk fleet orders, on-site deployment and a service desk that will actually answer the phone before the third ring.',
        'services'    => [
            'Business and education fleet pricing',
            'On-site deployment and imaging',
            'Loaner machines during repairs',
            'Next-day delivery across the metro',
        ],
        'hours'       => [
            'Monday'    => '9:00 – 19:00',
            'Tuesday'   => '9:00 – 19:00',
            'Wednesday' => '9:00 – 19:00',
            'Thursday'  => '9:00 – 19:00',
            'Friday'    => '9:00 – 19:00',
            'Saturday'  => '10:00 – 17:00',
            'Sunday'    => 'Closed',
        ],
    ],
    'harbourside-audio' => [
        'id'          => 'harbourside-audio',
        'name'        => 'Harbourside Audio Room',
        'city'        => 'Harbourside',
        'country'     => 'United States',
        'address'     => '5 Lumen Quay',
        'phone'       => '+1 617 555 0166',
        'hours_short' => 'Tue–Sun · 11am–7pm',
        'flagship'    => false,
        'icon'        => '🎧',
        'color'       => '#7c3aed',
        'blurb'       => 'A small shop dedicated almost entirely to audio. Bring your own music, take as long as you like, and nobody will hover behind you while you decide.',
        'services'    => [
            'Extended listening sessions — bring your own files',
            'Headphone measurement and comparison',
            'Custom in-ear fitting appointments',
            'Cable and amp advice that is not upselling',
        ],
        'hours'       => [
            'Monday'    => 'Closed',
            'Tuesday'   => '11:00 – 19:00',
            'Wednesday' => '11:00 – 19:00',
            'Thursday'  => '11:00 – 19:00',
            'Friday'    => '11:00 – 20:00',
            'Saturday'  => '10:00 – 20:00',
            'Sunday'    => '12:00 – 17:00',
        ],
    ],
];
