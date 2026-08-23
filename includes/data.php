<?php
/**
 * Content store for "Switchback Supply" — a fictional cycling and trail
 * gear outfitter.
 *
 * No database. This file is the single source of truth for the store profile,
 * categories, products, coupons, promotions, editorial, workshops and PDFs.
 *
 * Product shape follows the GA4 ecommerce "item" convention so it maps cleanly
 * onto the dataLayer (item_id, item_name, item_brand, price, …).
 */

$STORE = [
    'name'     => 'Switchback Supply',
    'legal'    => 'Switchback Supply BV',
    'currency' => 'EUR',
    'symbol'   => '€',
    'icon'     => '⛰',
    'tagline'  => 'Gear that survives the descent.',
];

/* ---------------------------------------------------------------------------
 * Categories
 * ------------------------------------------------------------------------ */
$CATEGORIES = [
    'bikes' => [
        'id'    => 'bikes',
        'name'  => 'Bikes & Frames',
        'code'  => 'BK',
        'blurb' => 'Gravel, trail and all-road builds specced for people who ride in bad weather on purpose.',
        'color' => '#C8FF3D',
        'icon'  => '🚲',
    ],
    'wheels-drivetrain' => [
        'id'    => 'wheels-drivetrain',
        'name'  => 'Wheels & Drivetrain',
        'code'  => 'WD',
        'blurb' => 'Wheelsets, cassettes, chains and cranks. The parts that wear out and the parts that should not.',
        'color' => '#4EA8DE',
        'icon'  => '⚙️',
    ],
    'apparel' => [
        'id'    => 'apparel',
        'name'  => 'Apparel',
        'code'  => 'AP',
        'blurb' => 'Bib shorts, shells and layers cut for riding position, not for standing still looking at them.',
        'color' => '#FF7A45',
        'icon'  => '🧥',
    ],
    'packs-luggage' => [
        'id'    => 'packs-luggage',
        'name'  => 'Packs & Luggage',
        'code'  => 'PL',
        'blurb' => 'Frame bags, seat packs and panniers that stay where you bolted them.',
        'color' => '#A78BFA',
        'icon'  => '🎒',
    ],
    'tools-spares' => [
        'id'    => 'tools-spares',
        'name'  => 'Tools & Spares',
        'code'  => 'TS',
        'blurb' => 'Trailside fixes and workshop kit. Everything here has got somebody home at least once.',
        'color' => '#F5D547',
        'icon'  => '🔧',
    ],
];

/* ---------------------------------------------------------------------------
 * Terrain facets — used by the category sidebar filter.
 * ------------------------------------------------------------------------ */
$TERRAIN = [
    'gravel'     => 'Gravel',
    'trail'      => 'Trail / MTB',
    'road'       => 'Road',
    'bikepack'   => 'Bikepacking',
    'allround'   => 'All-round',
];

/* ---------------------------------------------------------------------------
 * Products
 * ------------------------------------------------------------------------ */
$PRODUCTS = [
    /* ---------------- Bikes & frames ---------------- */
    'SW-BK-4100' => [
        'id'       => 'SW-BK-4100',
        'name'     => 'Meridian AL Gravel',
        'brand'    => 'Switchback',
        'category' => 'bikes',
        'price'    => 1899.00,
        'rating'   => 4.7,
        'terrain'  => 'gravel',
        'weight'   => '9.8 kg',
        'material' => '6069 triple-butted aluminium',
        'warranty' => '5 years frame',
        'specs'    => [
            'Frame'      => '6069 triple-butted aluminium, T47 BB',
            'Fork'       => 'Full carbon, 12×100 thru-axle, 3-pack mounts',
            'Drivetrain' => 'Shimano GRX 1×12, 40T',
            'Brakes'     => 'GRX hydraulic disc, 160/160 mm',
            'Wheels'     => 'Switchback Trace 650b, 24 mm internal',
            'Tyres'      => '47 mm tubeless, file tread',
            'Clearance'  => '50 mm at 650b, 45 mm at 700c',
        ],
        'desc'     => 'The bike we sell most of, and the one most of the staff ride. Aluminium because it takes a hit and keeps going, and enough clearance that mud is an inconvenience rather than the end of the ride.',
        'variants' => [
            ['id' => 's',  'name' => 'S — 165–172 cm'],
            ['id' => 'm',  'name' => 'M — 172–179 cm'],
            ['id' => 'l',  'name' => 'L — 179–186 cm'],
            ['id' => 'xl', 'name' => 'XL — 186–194 cm'],
        ],
        'options'  => [
            ['id' => 'build', 'label' => 'Build level', 'choices' => [
                ['id' => 'grx600',  'name' => 'GRX 600 mechanical', 'price' => 0],
                ['id' => 'grx800',  'name' => 'GRX 800 mechanical', 'price' => 420.00],
                ['id' => 'grxdi2',  'name' => 'GRX Di2 electronic',  'price' => 1150.00],
            ]],
            ['id' => 'wheels', 'label' => 'Wheel upgrade', 'choices' => [
                ['id' => 'alloy',  'name' => 'Trace alloy (stock)', 'price' => 0],
                ['id' => 'carbon', 'name' => 'Ridgeline carbon',    'price' => 890.00],
            ]],
        ],
    ],
    'SW-BK-4210' => [
        'id'       => 'SW-BK-4210',
        'name'     => 'Cairn 140 Trail',
        'brand'    => 'Switchback',
        'category' => 'bikes',
        'price'    => 2740.00,
        'rating'   => 4.8,
        'terrain'  => 'trail',
        'weight'   => '13.4 kg',
        'material' => 'Carbon front, alloy rear',
        'warranty' => 'Lifetime frame',
        'specs'    => [
            'Frame'      => 'Carbon front triangle, alloy stays, 140 mm',
            'Fork'       => '150 mm air, 44 mm offset',
            'Drivetrain' => 'SRAM GX Eagle 1×12',
            'Brakes'     => '4-piston, 200/180 mm',
            'Wheels'     => '29 in, 30 mm internal, alloy',
            'Tyres'      => '2.4 in front / 2.35 in rear',
            'Geometry'   => '64.5° head angle, 77° seat angle',
        ],
        'desc'     => 'A 140 mm trail bike with a slack front and a steep seat tube, which is a long way of saying it climbs better than it has any right to and does not get frightening pointing down.',
        'variants' => [
            ['id' => 's',  'name' => 'S — 160–170 cm'],
            ['id' => 'm',  'name' => 'M — 170–178 cm'],
            ['id' => 'l',  'name' => 'L — 178–187 cm'],
        ],
        'options'  => [
            ['id' => 'suspension', 'label' => 'Suspension', 'choices' => [
                ['id' => 'select', 'name' => 'Select air (stock)', 'price' => 0],
                ['id' => 'ultimate', 'name' => 'Ultimate air + coil shock', 'price' => 760.00],
            ]],
        ],
    ],
    'SW-BK-4315' => [
        'id'       => 'SW-BK-4315',
        'name'     => 'Meridian Frameset',
        'brand'    => 'Switchback',
        'category' => 'bikes',
        'price'    => 749.00,
        'rating'   => 4.6,
        'terrain'  => 'gravel',
        'weight'   => '1.72 kg frame',
        'material' => '6069 triple-butted aluminium',
        'warranty' => '5 years frame',
        'specs'    => [
            'Frame'     => '6069 triple-butted aluminium, T47 BB',
            'Fork'      => 'Full carbon, 3-pack mounts',
            'Headset'   => 'Included, sealed cartridge',
            'Routing'   => 'Internal, dropper-ready',
            'Mounts'    => 'Triple bottle, top tube, fork 3-pack, rack',
            'Clearance' => '50 mm at 650b',
        ],
        'desc'     => 'The Meridian frame and fork on their own, with headset and thru-axles, for people who already own a parts bin and strong opinions about what goes in it.',
        'variants' => [
            ['id' => 's',  'name' => 'S'],
            ['id' => 'm',  'name' => 'M'],
            ['id' => 'l',  'name' => 'L'],
            ['id' => 'xl', 'name' => 'XL'],
        ],
        'options'  => [
            ['id' => 'finish', 'label' => 'Finish', 'choices' => [
                ['id' => 'raw',   'name' => 'Raw clearcoat', 'price' => 0],
                ['id' => 'slate', 'name' => 'Slate matte',   'price' => 60.00],
                ['id' => 'lime',  'name' => 'Hi-vis lime',   'price' => 60.00],
            ]],
        ],
    ],

    /* ---------------- Wheels & drivetrain ---------------- */
    'SW-WD-2201' => [
        'id'       => 'SW-WD-2201',
        'name'     => 'Ridgeline Carbon Wheelset',
        'brand'    => 'Switchback',
        'category' => 'wheels-drivetrain',
        'price'    => 1240.00,
        'rating'   => 4.9,
        'terrain'  => 'gravel',
        'weight'   => '1,480 g pair',
        'material' => 'Carbon, hooked bead',
        'warranty' => 'Lifetime, crash replacement',
        'specs'    => [
            'Rim depth'    => '32 mm',
            'Internal'     => '25 mm',
            'Hub'          => '6-pawl, 5° engagement',
            'Spokes'       => '24 front / 24 rear, straight pull',
            'Freehub'      => 'HG / XDR / Micro Spline',
            'Max tyre'     => '55 mm',
            'Rider limit'  => '120 kg system',
        ],
        'desc'     => 'Hooked carbon rims, a hub that engages fast enough to matter on a technical climb, and a crash replacement policy we actually honour. Tubeless tape and valves in the box.',
        'variants' => [
            ['id' => 'hg',   'name' => 'Shimano HG freehub'],
            ['id' => 'xdr',  'name' => 'SRAM XDR freehub'],
            ['id' => 'ms',   'name' => 'Micro Spline freehub'],
        ],
        'options'  => [
            ['id' => 'size', 'label' => 'Wheel size', 'choices' => [
                ['id' => '700c', 'name' => '700c', 'price' => 0],
                ['id' => '650b', 'name' => '650b', 'price' => 0],
            ]],
        ],
    ],
    'SW-WD-2340' => [
        'id'       => 'SW-WD-2340',
        'name'     => 'Trace Alloy Wheelset',
        'brand'    => 'Switchback',
        'category' => 'wheels-drivetrain',
        'price'    => 480.00,
        'rating'   => 4.5,
        'terrain'  => 'allround',
        'weight'   => '1,790 g pair',
        'material' => '6061 alloy, tubeless',
        'warranty' => '3 years',
        'specs'    => [
            'Rim depth'   => '24 mm',
            'Internal'    => '24 mm',
            'Hub'         => '4-pawl, 7.5° engagement',
            'Spokes'      => '28 front / 28 rear, J-bend',
            'Freehub'     => 'HG / XDR',
            'Max tyre'    => '55 mm',
            'Rider limit' => '130 kg system',
        ],
        'desc'     => 'J-bend spokes because you can get them anywhere, and a rim that takes a dent rather than a crack. The sensible wheelset, and the one we fit to most winter bikes.',
        'variants' => [
            ['id' => 'hg',  'name' => 'Shimano HG freehub'],
            ['id' => 'xdr', 'name' => 'SRAM XDR freehub'],
        ],
        'options'  => [],
    ],
    'SW-WD-2455' => [
        'id'       => 'SW-WD-2455',
        'name'     => 'Sealed Chain & Cassette Kit',
        'brand'    => 'Kettenwerk',
        'category' => 'wheels-drivetrain',
        'price'    => 148.00,
        'rating'   => 4.4,
        'terrain'  => 'allround',
        'weight'   => '612 g',
        'material' => 'Nickel-plated steel',
        'warranty' => '2 years',
        'specs'    => [
            'Speeds'     => '12',
            'Range'      => '10–51T',
            'Chain'      => '126 links, quick link included',
            'Coating'    => 'Nickel plate, waxed from new',
            'Compatible' => 'Shimano HG / Micro Spline',
        ],
        'desc'     => 'Chain and cassette matched and pre-waxed, so the first two hundred kilometres are silent. Comes with a quick link and the wear gauge you will forget to use.',
        'variants' => [],
        'options'  => [],
    ],
    'SW-WD-2510' => [
        'id'       => 'SW-WD-2510',
        'name'     => 'Terra 47 Tubeless Tyre',
        'brand'    => 'Kettenwerk',
        'category' => 'wheels-drivetrain',
        'price'    => 62.00,
        'rating'   => 4.6,
        'terrain'  => 'gravel',
        'weight'   => '480 g',
        'material' => '120 TPI casing',
        'warranty' => '1 year',
        'specs'    => [
            'Width'    => '47 mm at 650b',
            'Casing'   => '120 TPI, sidewall protection',
            'Tread'    => 'File centre, shouldered edge',
            'Pressure' => '1.8–3.2 bar',
            'Tubeless' => 'Yes',
        ],
        'desc'     => 'Fast down the middle, grippy when you lean it over, and a sidewall that has survived every flint track we have thrown at it. Sold singly.',
        'variants' => [
            ['id' => '650b', 'name' => '650b × 47'],
            ['id' => '700c', 'name' => '700c × 42'],
        ],
        'options'  => [],
    ],

    /* ---------------- Apparel ---------------- */
    'SW-AP-6120' => [
        'id'       => 'SW-AP-6120',
        'name'     => 'Traverse Bib Shorts',
        'brand'    => 'Switchback',
        'category' => 'apparel',
        'price'    => 165.00,
        'rating'   => 4.8,
        'terrain'  => 'allround',
        'weight'   => '198 g',
        'material' => 'Recycled nylon / elastane',
        'warranty' => '2 years stitching',
        'specs'    => [
            'Chamois'    => 'Multi-density, 6 h rated',
            'Fabric'     => 'Recycled nylon, 210 gsm',
            'Leg gripper'=> 'Raw-cut silicone-free',
            'Straps'     => 'Mesh, drop-tail comfort break',
            'Care'       => '30 °C, no softener',
        ],
        'desc'     => 'Six-hour chamois, raw-cut legs that do not leave a mark, and a drop tail so you do not have to strip to the waist at a petrol station.',
        'variants' => [
            ['id' => 'xs', 'name' => 'XS'],
            ['id' => 's',  'name' => 'S'],
            ['id' => 'm',  'name' => 'M'],
            ['id' => 'l',  'name' => 'L'],
            ['id' => 'xl', 'name' => 'XL'],
        ],
        'options'  => [
            ['id' => 'cut', 'label' => 'Cut', 'choices' => [
                ['id' => 'mens',  'name' => "Men's cut", 'price' => 0],
                ['id' => 'womens','name' => "Women's cut", 'price' => 0],
            ]],
        ],
    ],
    'SW-AP-6240' => [
        'id'       => 'SW-AP-6240',
        'name'     => 'Coldfront 3L Shell',
        'brand'    => 'Switchback',
        'category' => 'apparel',
        'price'    => 289.00,
        'rating'   => 4.7,
        'terrain'  => 'allround',
        'weight'   => '310 g',
        'material' => '3-layer membrane, PFC-free',
        'warranty' => '3 years',
        'specs'    => [
            'Waterproof'  => '20,000 mm',
            'Breathable'  => '25,000 g/m²/24h',
            'Seams'       => 'Fully taped',
            'Pockets'     => 'Two rear, one chest, all waterproof',
            'Cut'         => 'Riding position, dropped hem',
            'DWR'         => 'PFC-free',
        ],
        'desc'     => 'A proper three-layer shell cut for the drops rather than the pub. Pit zips, a hood that fits over a helmet, and rear pockets you can reach while moving.',
        'variants' => [
            ['id' => 's',  'name' => 'S'],
            ['id' => 'm',  'name' => 'M'],
            ['id' => 'l',  'name' => 'L'],
            ['id' => 'xl', 'name' => 'XL'],
        ],
        'options'  => [
            ['id' => 'colour', 'label' => 'Colour', 'choices' => [
                ['id' => 'slate', 'name' => 'Slate',    'price' => 0],
                ['id' => 'lime',  'name' => 'Hi-vis lime', 'price' => 0],
                ['id' => 'black', 'name' => 'Black',    'price' => 0],
            ]],
        ],
    ],
    'SW-AP-6355' => [
        'id'       => 'SW-AP-6355',
        'name'     => 'Merino Base Layer 190',
        'brand'    => 'Nordwol',
        'category' => 'apparel',
        'price'    => 78.00,
        'rating'   => 4.6,
        'terrain'  => 'allround',
        'weight'   => '175 g',
        'material' => '100% merino, 190 gsm',
        'warranty' => '1 year',
        'specs'    => [
            'Weight'  => '190 gsm',
            'Fibre'   => '18.5 micron merino',
            'Seams'   => 'Flatlock, offset shoulder',
            'Range'   => '−5 °C to 15 °C',
            'Care'    => 'Machine wash 30 °C',
        ],
        'desc'     => 'The layer that makes a mediocre jacket work. Long enough in the body to stay tucked in, and it does not start smelling on day two of a tour.',
        'variants' => [
            ['id' => 's',  'name' => 'S'],
            ['id' => 'm',  'name' => 'M'],
            ['id' => 'l',  'name' => 'L'],
            ['id' => 'xl', 'name' => 'XL'],
        ],
        'options'  => [
            ['id' => 'sleeve', 'label' => 'Sleeve', 'choices' => [
                ['id' => 'long',  'name' => 'Long sleeve',  'price' => 0],
                ['id' => 'short', 'name' => 'Short sleeve', 'price' => -12.00],
            ]],
        ],
    ],

    /* ---------------- Packs & luggage ---------------- */
    'SW-PL-8110' => [
        'id'       => 'SW-PL-8110',
        'name'     => 'Contour Frame Bag 6L',
        'brand'    => 'Switchback',
        'category' => 'packs-luggage',
        'price'    => 124.00,
        'rating'   => 4.7,
        'terrain'  => 'bikepack',
        'weight'   => '340 g',
        'material' => 'X-Pac VX21, welded seams',
        'warranty' => 'Lifetime repair',
        'specs'    => [
            'Volume'   => '6 litres',
            'Fabric'   => 'X-Pac VX21, welded',
            'Mounting' => 'Bolt-on or strap, both included',
            'Zips'     => 'Water-resistant, dual pull',
            'Ports'    => 'Hydration and cable pass-through',
        ],
        'desc'     => 'Welded rather than stitched, so water has nowhere to get in. Bolts straight to the Meridian frame mounts, or straps to anything else.',
        'variants' => [
            ['id' => 's', 'name' => 'S — fits S/M frames'],
            ['id' => 'l', 'name' => 'L — fits L/XL frames'],
        ],
        'options'  => [],
    ],
    'SW-PL-8225' => [
        'id'       => 'SW-PL-8225',
        'name'     => 'Tailwind Seat Pack 14L',
        'brand'    => 'Switchback',
        'category' => 'packs-luggage',
        'price'    => 148.00,
        'rating'   => 4.5,
        'terrain'  => 'bikepack',
        'weight'   => '470 g',
        'material' => 'X-Pac VX42, roll-top',
        'warranty' => 'Lifetime repair',
        'specs'    => [
            'Volume'    => '8–14 litres, roll-top',
            'Fabric'    => 'X-Pac VX42',
            'Stability' => 'Internal stiffener + side straps',
            'Clearance' => 'Needs 200 mm exposed post',
            'Light'     => 'Rear loop and daisy chain',
        ],
        'desc'     => 'The internal stiffener is the whole point — this is the seat pack that does not wag when you get out of the saddle. Roll it down to eight litres or fill it to fourteen.',
        'variants' => [],
        'options'  => [
            ['id' => 'harness', 'label' => 'Mounting', 'choices' => [
                ['id' => 'strap',   'name' => 'Strap mount (stock)', 'price' => 0],
                ['id' => 'harness', 'name' => 'Quick-release harness', 'price' => 54.00],
            ]],
        ],
    ],
    'SW-PL-8340' => [
        'id'       => 'SW-PL-8340',
        'name'     => 'Commuter Pannier 20L',
        'brand'    => 'Nordwol',
        'category' => 'packs-luggage',
        'price'    => 96.00,
        'rating'   => 4.4,
        'terrain'  => 'road',
        'weight'   => '820 g',
        'material' => 'Recycled tarpaulin',
        'warranty' => '5 years',
        'specs'    => [
            'Volume'   => '20 litres',
            'Fabric'   => 'Recycled tarpaulin, welded',
            'Mount'    => 'Hook-and-cam, fits 8–16 mm rails',
            'Laptop'   => 'Padded 15 in sleeve',
            'Carry'    => 'Shoulder strap included',
        ],
        'desc'     => 'Fully waterproof, takes a fifteen-inch laptop, and unclips into a shoulder bag without looking like you cycled in. Sold singly.',
        'variants' => [
            ['id' => 'black', 'name' => 'Black'],
            ['id' => 'olive', 'name' => 'Olive'],
        ],
        'options'  => [],
    ],

    /* ---------------- Tools & spares ---------------- */
    'SW-TS-1105' => [
        'id'       => 'SW-TS-1105',
        'name'     => 'Trailside Multi-Tool 17',
        'brand'    => 'Switchback',
        'category' => 'tools-spares',
        'price'    => 54.00,
        'rating'   => 4.8,
        'terrain'  => 'trail',
        'weight'   => '164 g',
        'material' => 'S2 steel bits, alloy body',
        'warranty' => 'Lifetime',
        'specs'    => [
            'Functions' => '17',
            'Bits'      => 'S2 tool steel, hardened',
            'Includes'  => 'Chain breaker, T25, spoke keys',
            'Body'      => 'Forged alloy with magnet',
            'Case'      => 'Included',
        ],
        'desc'     => 'Seventeen functions, a chain breaker that actually works under load, and a magnet so the bits stay put when your hands are cold and shaking.',
        'variants' => [],
        'options'  => [],
    ],
    'SW-TS-1220' => [
        'id'       => 'SW-TS-1220',
        'name'     => 'Workshop Torque Driver',
        'brand'    => 'Kettenwerk',
        'category' => 'tools-spares',
        'price'    => 118.00,
        'rating'   => 4.7,
        'terrain'  => 'allround',
        'weight'   => '390 g',
        'material' => 'Calibrated steel',
        'warranty' => '3 years, recalibration included',
        'specs'    => [
            'Range'    => '2–14 Nm',
            'Accuracy' => '±4%',
            'Bits'     => '10 piece, S2 steel',
            'Cert'     => 'Individually calibrated, certificate in box',
            'Case'     => 'Moulded, wall-mountable',
        ],
        'desc'     => 'Two to fourteen newton metres, individually calibrated, with the certificate in the box. If you own carbon parts this is not optional.',
        'variants' => [],
        'options'  => [],
    ],
    'SW-TS-1335' => [
        'id'       => 'SW-TS-1335',
        'name'     => 'Tubeless Repair Kit',
        'brand'    => 'Kettenwerk',
        'category' => 'tools-spares',
        'price'    => 28.00,
        'rating'   => 4.5,
        'terrain'  => 'gravel',
        'weight'   => '92 g',
        'material' => 'Alloy tool, rubber plugs',
        'warranty' => '1 year',
        'specs'    => [
            'Plugs'   => '15 bacon strips, 5 mm',
            'Tool'    => 'Alloy reamer + forked inserter',
            'Extras'  => 'Valve core tool, spare cores',
            'Storage' => 'Bar-end plug canister',
            'Fits'    => 'Any drop or flat bar',
        ],
        'desc'     => 'Lives in your bar end so you cannot leave it at home. Fifteen plugs, a valve core tool, and the spare cores you will inevitably need.',
        'variants' => [],
        'options'  => [],
    ],
    'SW-TS-1450' => [
        'id'       => 'SW-TS-1450',
        'name'     => 'Trail Mini Pump 120psi',
        'brand'    => 'Switchback',
        'category' => 'tools-spares',
        'price'    => 46.00,
        'rating'   => 4.3,
        'terrain'  => 'allround',
        'weight'   => '128 g',
        'material' => 'Alloy barrel',
        'warranty' => '2 years',
        'specs'    => [
            'Max pressure' => '120 psi / 8.3 bar',
            'Valve'        => 'Presta and Schrader, no swap',
            'Hose'         => 'Flexible, stows in handle',
            'Mount'        => 'Bottle cage bracket included',
            'Length'       => '19 cm',
        ],
        'desc'     => 'A flexible hose that stows inside the handle, so you are not levering on a valve stem at the roadside. Gets a gravel tyre to riding pressure in about ninety strokes.',
        'variants' => [],
        'options'  => [],
    ],
];

/* ---------------------------------------------------------------------------
 * Coupon / promo codes.
 * ------------------------------------------------------------------------ */
$COUPONS = [
    'SWITCH10'  => ['code' => 'SWITCH10',  'type' => 'percent', 'amount' => 10,    'label' => '10% off your order'],
    'WINTER25'  => ['code' => 'WINTER25',  'type' => 'fixed',   'amount' => 25.00, 'label' => '€25 off orders over €150'],
];

/* ---------------------------------------------------------------------------
 * Promotions (view_promotion / select_promotion)
 * ------------------------------------------------------------------------ */
$PROMOTIONS = [
    'winter' => [
        'promotion_id'   => 'PROMO_WINTERKIT',
        'promotion_name' => 'Winter Kit Clearance',
        'creative_name'  => 'hero_panel',
        'creative_slot'  => 'home_hero',
    ],
    'fitting' => [
        'promotion_id'   => 'PROMO_FREEFITTING',
        'promotion_name' => 'Free Bike Fitting With Any Frame',
        'creative_name'  => 'strip_banner',
        'creative_slot'  => 'home_strip',
    ],
];

/* ---------------------------------------------------------------------------
 * Kit builder (builder.php)
 * ------------------------------------------------------------------------ */
$FINDER = [
    'id'               => 'kit_builder',
    'nav_label'        => 'Kit builder',
    'title'            => 'Build your kit',
    'intro'            => 'Answer four questions about how and where you ride, and we will pull a shortlist off the shelves. It is what the workshop staff would ask you anyway.',
    'result_list_id'   => 'builder_recommendations',
    'result_list_name' => 'Kit Builder Recommendations',
    'result_count'     => 4,
    'questions'        => [
        ['id' => 'terrain',  'q' => 'Where do you actually ride?',      'a' => ['Gravel and farm tracks', 'Singletrack and trail centres', 'Tarmac, mostly', 'Loaded, for days at a time']],
        ['id' => 'weather',  'q' => 'What do you ride in?',             'a' => ['Anything, all year', 'Dry days by choice', 'Winter commuting', 'Summer touring']],
        ['id' => 'priority', 'q' => 'What matters most this season?',   'a' => ['Going faster', 'Staying dry', 'Carrying more', 'Fixing things myself']],
        ['id' => 'budget',   'q' => 'Roughly what are you spending?',   'a' => ['Under €100', '€100–€400', '€400–€1,500', 'A whole new bike']],
    ],
];

/* ---------------------------------------------------------------------------
 * Contact details
 * ------------------------------------------------------------------------ */
$CONTACT = [
    'email'    => 'workshop@switchbacksupply.example',
    'phone'    => '+31 20 555 0184',
    'hours'    => 'Tue–Sat, 09:00–18:00 (CET)',
    'address'  => "Switchback Supply BV\nVeerkade 22\n1012 XR Amsterdam\nNetherlands",
    'subjects' => [
        'Order or delivery',
        'Sizing and fit',
        'Warranty or repair',
        'Workshop booking',
        'Clubs, teams and trade',
    ],
];

/* ---------------------------------------------------------------------------
 * Club, team and trade lead capture (teams.php)
 *
 * A working lead form. It emits no dataLayer event — this store's tracking
 * spec is GA4 ecommerce plus login / logout / sign_up only.
 * ------------------------------------------------------------------------ */
$TEAMS = [
    'heading' => 'Clubs, teams and trade',
    'intro'   => 'We kit out about forty clubs and a handful of race teams across the Benelux. Group pricing starts at eight riders, custom apparel at twenty, and every account gets workshop priority through the season.',
    'points'  => [
        'Group pricing from eight riders, no season commitment',
        'Custom club apparel from twenty units, six week lead time',
        'Priority workshop slots for account riders through race season',
        'Free race-day mechanic at two events per season',
        'Demo fleet available for club test days',
    ],
    'sizes'   => ['8–20 riders', '20–50 riders', '50–120 riders', '120+ riders', 'Retail or trade account'],
    'types'   => ['Cycling club', 'Race team', 'Tour operator', 'Retailer', 'Corporate or workplace'],
];

/* ---------------------------------------------------------------------------
 * Newsletter
 * ------------------------------------------------------------------------ */
$NEWSLETTER = [
    'heading' => 'The Service Interval',
    'blurb'   => 'Every fortnight: one workshop technique, one route worth the train fare, and honest notes on what broke in testing. No launch hype.',
];

/* ---------------------------------------------------------------------------
 * Editorial
 * ------------------------------------------------------------------------ */
$BLOG_META = [
    'title' => 'The Workshop Log',
    'intro' => 'What comes across the stand, what fails and why, and the maintenance arguments we keep having with customers who are usually right.',
];

$BLOG_POSTS = [
    'tyre-pressure-is-the-free-upgrade' => [
        'slug'      => 'tyre-pressure-is-the-free-upgrade',
        'title'     => 'Tyre pressure is the only free upgrade left',
        'category'  => 'Setup',
        'author'    => 'Joran Feld',
        'date'      => '4 April 2026',
        'read_time' => 7,
        'color'     => '#C8FF3D',
        'icon'      => '📉',
        'excerpt'   => 'Most riders are ten to fifteen psi over where they should be, and it costs them grip, comfort and — counterintuitively — speed.',
        'body'      => [
            ['type' => 'p',  'text' => 'Almost every bike that comes into the workshop for a "it feels harsh" complaint is running too much pressure. Not slightly too much. Frequently fifteen psi over anything defensible for the tyre, the rider and the surface.'],
            ['type' => 'h2', 'text' => 'Where the myth came from'],
            ['type' => 'p',  'text' => 'For decades the received wisdom was that harder equals faster, and on a perfectly smooth drum in a laboratory that is true. On an actual road it stops being true well before you reach the pressure printed on your sidewall.'],
            ['type' => 'p',  'text' => 'The reason is impedance. Above a certain pressure the tyre stops absorbing surface texture and starts transmitting it into the bike and the rider. Your body absorbs that energy instead, and your body is a far worse suspension medium than forty grams of rubber.'],
            ['type' => 'quote', 'text' => 'The fastest pressure is the lowest one that does not let the rim hit the ground. Everything above that is you paying for nothing.'],
            ['type' => 'h2', 'text' => 'A starting point that is not a formula'],
            ['type' => 'p',  'text' => 'Take your system weight — you, the bike, and everything strapped to it. Divide it in kilos by two to get a rough front and rear split, weighted about 40/60. Then for a 47 mm tubeless gravel tyre, start near 1.9 bar rear and 1.7 bar front for an eighty kilo system, and adjust from there.'],
            ['type' => 'p',  'text' => 'Go down in tenths of a bar, not in whole units. You are looking for the point where the tyre starts feeling vague in corners or you hear the rim on a hard hit. Come up one tenth from there and stop.'],
            ['type' => 'h2', 'text' => 'What actually changes'],
            ['type' => 'p',  'text' => 'Grip improves first and most obviously, particularly on loose-over-hard surfaces. Comfort follows. Rolling resistance on real surfaces usually improves too, though you will not feel that directly — you will just be less tired at hour four.'],
            ['type' => 'p',  'text' => 'One caveat worth taking seriously: if you are running tubes, your floor for pinch flats is meaningfully higher. This advice is written for tubeless setups, and it is the strongest argument for converting.'],
        ],
    ],
    'why-your-bottom-bracket-creaks' => [
        'slug'      => 'why-your-bottom-bracket-creaks',
        'title'     => 'Why your bottom bracket creaks (it usually is not the bottom bracket)',
        'category'  => 'Workshop',
        'author'    => 'Ines Halvorsen',
        'date'      => '11 March 2026',
        'read_time' => 6,
        'color'     => '#4EA8DE',
        'icon'      => '🔩',
        'excerpt'   => 'A creak under load travels through the frame, so where you hear it and where it comes from are rarely the same place.',
        'body'      => [
            ['type' => 'p',  'text' => 'Roughly one in five bikes booked in for a bottom bracket replacement does not need one. The creak is real, the diagnosis is wrong, and the customer has usually already bought a bottom bracket.'],
            ['type' => 'h2', 'text' => 'Sound travels through aluminium'],
            ['type' => 'p',  'text' => 'A frame is a rigid structure. A noise generated at the saddle rails is transmitted through the seatpost, the seat tube and into the bottom bracket shell, which is where your ears — sitting directly above it and pedalling — will place it.'],
            ['type' => 'p',  'text' => 'This is why "it creaks when I pedal hard" is not diagnostic. Everything creaks when you pedal hard, because that is when the frame is loaded.'],
            ['type' => 'h2', 'text' => 'The order we actually check'],
            ['type' => 'p',  'text' => 'Saddle rail clamp first, because it is the most common and takes thirty seconds. Then the seatpost itself: out, cleaned, correct paste or carbon grip depending on material, back in to the right torque.'],
            ['type' => 'p',  'text' => 'Then pedals. Pedal threads dry out and a dry pedal thread creaks convincingly under load. Then chainring bolts, then crank interface, and only then the bottom bracket bearings themselves.'],
            ['type' => 'quote', 'text' => 'If you replace a part and the noise persists, you have not fixed anything. You have just spent money and eliminated one suspect.'],
            ['type' => 'h2', 'text' => 'The one that catches everybody'],
            ['type' => 'p',  'text' => 'Bottle cage bolts. A loose cage bolt against a frame boss produces a creak indistinguishable from a drivetrain noise, and nobody checks them because nobody believes it. Check them.'],
        ],
    ],
    'against-the-n-plus-one-bike' => [
        'slug'      => 'against-the-n-plus-one-bike',
        'title'     => 'Against N+1: the case for owning fewer bikes',
        'category'  => 'Opinion',
        'author'    => 'Joran Feld',
        'date'      => '19 February 2026',
        'read_time' => 8,
        'color'     => '#FF7A45',
        'icon'      => '🚲',
        'excerpt'   => 'We sell bikes for a living, so take this with appropriate salt. Most people would ride more on one well-set-up bike than on three compromised ones.',
        'body'      => [
            ['type' => 'p',  'text' => 'The industry joke is that the correct number of bikes is N+1, where N is however many you currently own. It is a good joke and it has sold an enormous number of bicycles, including some of ours.'],
            ['type' => 'h2', 'text' => 'What actually happens with three bikes'],
            ['type' => 'p',  'text' => 'One of them is set up properly. The other two have a slightly wrong saddle height, tyres that have been at the wrong pressure for four months, and a chain nobody has waxed since autumn. You ride the good one and feel vaguely guilty about the others.'],
            ['type' => 'p',  'text' => 'Maintenance does not divide across a fleet; it multiplies. Three drivetrains wear whether or not you ride them, three sets of tubeless sealant dry out, and three bikes take up the space and attention that one bike would have received completely.'],
            ['type' => 'h2', 'text' => 'The genuine exception'],
            ['type' => 'p',  'text' => 'If you race, you need a race bike and a training bike, and that is not a lifestyle choice — it is a logistics requirement. Similarly, a dedicated winter commuter with mudguards and dynamo lighting earns its space in a way a third summer bike does not.'],
            ['type' => 'quote', 'text' => 'A bike you have to prepare before riding is a bike you will not ride on a marginal Tuesday evening. And marginal Tuesday evenings are most of cycling.'],
            ['type' => 'h2', 'text' => 'What we would rather sell you'],
            ['type' => 'p',  'text' => 'A second wheelset. It changes the bike more than a second bike does, costs a fraction as much, takes ninety seconds to swap and does not need its own drivetrain. Gravel tyres on one, fast road rubber on the other, and you have covered most of the ground a two-bike stable would.'],
        ],
    ],
    'wax-your-chain' => [
        'slug'      => 'wax-your-chain',
        'title'     => 'Wax your chain. Yes, it is worth the faff.',
        'category'  => 'Maintenance',
        'author'    => 'Ines Halvorsen',
        'date'      => '30 January 2026',
        'read_time' => 5,
        'color'     => '#F5D547',
        'icon'      => '🕯️',
        'excerpt'   => 'Immersion waxing sounds like an affectation until you get four thousand kilometres out of a chain and never touch a degreaser again.',
        'body'      => [
            ['type' => 'p',  'text' => 'Every few months someone in the workshop tries to talk a customer out of wet lube and into wax, and every few months that customer looks at the slow cooker on the bench and decides we have lost the plot. Then some of them try it, and none of them go back.'],
            ['type' => 'h2', 'text' => 'Why it works'],
            ['type' => 'p',  'text' => 'Wet lube is sticky. Sticky attracts grit. Grit turns your drivetrain into a grinding paste, which is why a wet-lubed chain goes black within two rides and takes your cassette with it.'],
            ['type' => 'p',  'text' => 'Wax is dry. Grit does not stick to it; it falls off. A waxed chain stays clean to the touch through an entire winter, and drivetrain wear drops dramatically because there is no abrasive slurry in the rollers.'],
            ['type' => 'h2', 'text' => 'The honest downsides'],
            ['type' => 'p',  'text' => 'The initial strip is genuinely tedious. A new chain arrives with a factory grease that has to come off completely, which means solvent, agitation and patience. Do it once, properly, and never again for the life of that chain.'],
            ['type' => 'p',  'text' => 'Re-waxing means taking the chain off, which means a quick link and a pair of pliers every three hundred to five hundred kilometres. It is fifteen minutes, and you can do a rotation of three chains so one is always ready.'],
            ['type' => 'quote', 'text' => 'You are trading a fiddly hour once for never degreasing a cassette again. We think that is a good trade.'],
            ['type' => 'p',  'text' => 'And if you cannot face the slow cooker: buy chains that come pre-waxed, run them until they need re-waxing, and send them to a service. Several exist. We do it in-house for account customers.'],
        ],
    ],
];

/* ---------------------------------------------------------------------------
 * Workshops / stores
 * ------------------------------------------------------------------------ */
$LOCATIONS = [
    'amsterdam-veerkade' => [
        'id'          => 'amsterdam-veerkade',
        'name'        => 'Amsterdam Workshop',
        'city'        => 'Amsterdam',
        'region'      => 'Noord-Holland',
        'country'     => 'Netherlands',
        'address'     => 'Veerkade 22',
        'phone'       => '+31 20 555 0184',
        'hours_short' => 'Tue–Sat · 09:00–18:00',
        'flagship'    => true,
        'icon'        => '🔧',
        'color'       => '#C8FF3D',
        'blurb'       => 'Head office, main workshop and the demo fleet. Six stands, a wheel-building bench and a fit studio in the back.',
        'services'    => [
            'Full workshop — six stands, same-week turnaround',
            'Bike fitting studio, 90 minute sessions',
            'Wheel building and truing',
            'Demo fleet — gravel and trail, book online',
            'Suspension service, in-house',
        ],
        'hours'       => [
            'Monday' => 'Closed', 'Tuesday' => '09:00 – 18:00', 'Wednesday' => '09:00 – 18:00',
            'Thursday' => '09:00 – 20:00', 'Friday' => '09:00 – 18:00',
            'Saturday' => '09:00 – 17:00', 'Sunday' => 'Closed',
        ],
    ],
    'utrecht-spoorlaan' => [
        'id'          => 'utrecht-spoorlaan',
        'name'        => 'Utrecht Store',
        'city'        => 'Utrecht',
        'region'      => 'Utrecht',
        'country'     => 'Netherlands',
        'address'     => 'Spoorlaan 8',
        'phone'       => '+31 30 555 0126',
        'hours_short' => 'Mon–Sat · 10:00–19:00',
        'flagship'    => false,
        'icon'        => '🚉',
        'color'       => '#4EA8DE',
        'blurb'       => 'Two minutes from Utrecht Centraal, built around commuters. Same-day puncture and brake work, no appointment.',
        'services'    => [
            'Walk-in repairs while you wait',
            'Full apparel and luggage range',
            'Commuter servicing packages',
            'Click and collect from 11:00 next day',
        ],
        'hours'       => [
            'Monday' => '10:00 – 19:00', 'Tuesday' => '10:00 – 19:00', 'Wednesday' => '10:00 – 19:00',
            'Thursday' => '10:00 – 21:00', 'Friday' => '10:00 – 19:00',
            'Saturday' => '10:00 – 18:00', 'Sunday' => 'Closed',
        ],
    ],
    'ghent-koolkaai' => [
        'id'          => 'ghent-koolkaai',
        'name'        => 'Ghent Outpost',
        'city'        => 'Ghent',
        'region'      => 'East Flanders',
        'country'     => 'Belgium',
        'address'     => 'Koolkaai 41',
        'phone'       => '+32 9 555 0193',
        'hours_short' => 'Wed–Sun · 10:00–18:00',
        'flagship'    => false,
        'icon'        => '🇧🇪',
        'color'       => '#FF7A45',
        'blurb'       => 'Our Flanders base, opened for the cobbled classics season and kept open because nobody wanted to close it.',
        'services'    => [
            'Cobbled-classics setup and advice',
            'Group ride departures, Saturday 08:00',
            'Race-day mechanic bookings',
            'Tubeless conversions while you wait',
        ],
        'hours'       => [
            'Monday' => 'Closed', 'Tuesday' => 'Closed', 'Wednesday' => '10:00 – 18:00',
            'Thursday' => '10:00 – 18:00', 'Friday' => '10:00 – 18:00',
            'Saturday' => '09:00 – 18:00', 'Sunday' => '10:00 – 16:00',
        ],
    ],
];

/* ---------------------------------------------------------------------------
 * DOWNLOADABLE DOCUMENTS
 *
 * Rendered to real PDFs on demand by download.php. Plain links — downloads
 * emit no dataLayer event on this store.
 * ------------------------------------------------------------------------- */
$DOCUMENTS = [
    'geometry-meridian' => [
        'id'      => 'geometry-meridian',
        'title'   => 'Meridian AL — Geometry & Sizing',
        'label'   => 'Geometry chart',
        'type'    => 'geometry',
        'product' => 'SW-BK-4100',
        'file'    => 'switchback-meridian-geometry.pdf',
        'summary' => 'Stack, reach and standover for all four sizes, plus how we actually recommend choosing.',
        'sections' => [
            ['heading' => 'Sizing by rider height', 'body' => [
                '- S: 165-172 cm. Stack 570 mm, reach 378 mm, standover 762 mm.',
                '- M: 172-179 cm. Stack 589 mm, reach 388 mm, standover 785 mm.',
                '- L: 179-186 cm. Stack 608 mm, reach 398 mm, standover 806 mm.',
                '- XL: 186-194 cm. Stack 627 mm, reach 410 mm, standover 828 mm.',
            ]],
            ['heading' => 'Choosing between two sizes', 'body' => [
                'Height ranges overlap deliberately. If you fall between two sizes, the deciding factor is reach preference rather than height.',
                'Choose the smaller size if you ride mostly technical terrain, want a more upright position, or are coming from a mountain bike.',
                'Choose the larger size if you ride long distances in the drops, have a long torso relative to your height, or are coming from a road bike.',
            ]],
            ['heading' => 'Shared geometry', 'body' => [
                'Head angle 70.5 degrees across all sizes. Seat angle 73.5 degrees. Bottom bracket drop 72 mm at 650b.',
                'Chainstay length 430 mm on S and M, 435 mm on L and XL, to keep weight distribution consistent across the range.',
            ]],
        ],
    ],
    'service-schedule' => [
        'id'      => 'service-schedule',
        'title'   => 'Service Schedule & Torque Values',
        'label'   => 'Service schedule',
        'type'    => 'manual',
        'product' => null,
        'file'    => 'switchback-service-schedule.pdf',
        'summary' => 'What to check when, and the torque figure for every fastener we would rather you did not overtighten.',
        'sections' => [
            ['heading' => 'Every ride', 'body' => [
                'Tyre pressure, quick release or thru-axle security, brake lever feel.',
                'Thirty seconds. This is the check that prevents most incidents.',
            ]],
            ['heading' => 'Every month', 'body' => [
                'Chain wear with a gauge. Replace at 0.5% for 12-speed, 0.75% for anything wider.',
                'Brake pad depth, rotor condition, cable or hose routing.',
                'Bolt check: bottle cages, rack mounts, stem faceplate, saddle rails.',
            ]],
            ['heading' => 'Torque values', 'body' => [
                '- Stem faceplate: 5 Nm, in a cross pattern, in stages.',
                '- Stem steerer clamp: 5 Nm.',
                '- Seatpost clamp: 5 Nm for alloy, 4 Nm for carbon posts.',
                '- Saddle rail clamp: 6 Nm.',
                '- Disc rotor bolts: 4 Nm, Torx T25.',
                '- Cassette lockring: 40 Nm.',
                '- Pedals: 35 Nm, greased threads.',
                'Anything carbon: use a torque driver, not judgement. Carbon fails suddenly.',
            ]],
        ],
    ],
    'sizing-apparel' => [
        'id'      => 'sizing-apparel',
        'title'   => 'Apparel Sizing Guide',
        'label'   => 'Sizing guide',
        'type'    => 'sizing',
        'product' => 'SW-AP-6120',
        'file'    => 'switchback-apparel-sizing.pdf',
        'summary' => 'Chest, waist and inseam measurements for every size, in both cuts.',
        'sections' => [
            ['heading' => 'How to measure', 'body' => [
                'Measure over a base layer, not over a jacket, and not bare. Keep the tape level and snug without compressing.',
                'Chest at the widest point. Waist at the natural waist, not at the hip. Inseam from crotch to floor without shoes.',
            ]],
            ['heading' => "Men's cut", 'body' => [
                '- XS: chest 86-91 cm, waist 71-76 cm',
                '- S: chest 91-97 cm, waist 76-81 cm',
                '- M: chest 97-102 cm, waist 81-86 cm',
                '- L: chest 102-107 cm, waist 86-94 cm',
                '- XL: chest 107-115 cm, waist 94-102 cm',
            ]],
            ['heading' => "Women's cut", 'body' => [
                '- XS: chest 81-86 cm, waist 63-68 cm',
                '- S: chest 86-91 cm, waist 68-73 cm',
                '- M: chest 91-97 cm, waist 73-79 cm',
                '- L: chest 97-102 cm, waist 79-86 cm',
                '- XL: chest 102-109 cm, waist 86-94 cm',
            ]],
            ['heading' => 'Between sizes', 'body' => [
                'Bib shorts: size down. The chamois should be held firmly in place and the fabric is designed to be under tension.',
                'Shells and jackets: size up if you intend to layer underneath, otherwise take your chest measurement.',
            ]],
        ],
    ],
    'team-pack' => [
        'id'      => 'team-pack',
        'title'   => 'Club, Team & Trade Pack',
        'label'   => 'Team pack',
        'type'    => 'trade',
        'product' => null,
        'file'    => 'switchback-team-pack.pdf',
        'summary' => 'Group pricing tiers, custom apparel minimums and lead times, and what account riders get.',
        'sections' => [
            ['heading' => 'Group pricing', 'body' => [
                'Accounts open at eight riders. Discount tiers step at 8, 20, 50 and 120 riders and are reviewed each season against actual spend.',
                'There is no minimum spend commitment and no exclusivity requirement.',
            ]],
            ['heading' => 'Custom apparel', 'body' => [
                'Minimum twenty units per garment. Six week lead time from artwork approval, eight during the January to March peak.',
                'Design support is included. We will not charge you for artwork revisions.',
            ]],
            ['heading' => 'What account riders get', 'body' => [
                '- Priority workshop booking through race season.',
                '- Free race-day mechanic support at two events per season.',
                '- Demo fleet access for club test days.',
                '- Crash replacement pricing on frames and wheels.',
            ]],
        ],
    ],
    'catalogue-current' => [
        'id'      => 'catalogue-current',
        'title'   => 'Current Range',
        'label'   => 'Full range',
        'type'    => 'catalogue',
        'product' => null,
        'file'    => 'switchback-current-range.pdf',
        'summary' => 'Everything in stock right now, by department, with prices and SKUs.',
        'sections' => [],
    ],
];
