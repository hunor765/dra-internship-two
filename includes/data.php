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
