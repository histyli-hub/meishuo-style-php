<?php
/**
 * Structured content arrays for products, news, and company strengths.
 * Replace these arrays with database queries (PDO/MySQL) when scaling up.
 */

$CATEGORIES = [
    'all'     => 'All equipment',
    'crawler' => 'Crawler-mounted mobile',
    'wheeled' => 'Wheel-mounted mobile',
    'modular' => 'Modular plants',
    'washing' => 'Washing equipment',
    'dust'    => 'Dust extraction',
    'special' => 'Special equipment',
];

$PRODUCTS = [
    [
        'id'       => 'mj-series',
        'cat'      => 'crawler',
        'series'   => 'MJ Series',
        'title'    => 'Tracked jaw crushers',
        'summary'  => 'High-throughput primary crushing on heavy-duty crawler tracks for quarries and demolition recycling.',
        'capacity' => 'Up to 450 t/h',
        'icon'     => 'jaw',
        'image'    => 'assets/images/jaw-crusher.jpg',
    ],
    [
        'id'       => 'mi-series',
        'cat'      => 'crawler',
        'series'   => 'MI Series',
        'title'    => 'Tracked impact crushers',
        'summary'  => 'Versatile HSI rotors engineered for limestone, asphalt, and reinforced concrete recycling.',
        'capacity' => 'Up to 400 t/h',
        'icon'     => 'impact',
        'image'    => 'assets/images/impact-crusher.jpg',
    ],
    [
        'id'       => 'mc-series',
        'cat'      => 'crawler',
        'series'   => 'MC Series',
        'title'    => 'Tracked cone crushers',
        'summary'  => 'Precision secondary and tertiary crushing for hard abrasive rock with automated CSS control.',
        'capacity' => 'Up to 380 t/h',
        'icon'     => 'cone',
        'image'    => 'assets/images/cone-crusher.jpg',
    ],
    [
        'id'       => 'vsi-series',
        'cat'      => 'crawler',
        'series'   => 'MV Series',
        'title'    => 'Tracked VSI cubizer crushers',
        'summary'  => 'Superior cubical aggregate shaping and manufactured sand production on a mobile chassis.',
        'capacity' => 'Up to 280 t/h',
        'icon'     => 'vsi',
        'image'    => 'assets/images/vsi-crusher.jpg',
    ],
    [
        'id'       => 'tx-series',
        'cat'      => 'crawler',
        'series'   => 'TX Series',
        'title'    => 'Crushing and screening complexes',
        'summary'  => 'Integrated single-machine plant enabling crushing and sizing without intermediate rehandling.',
        'capacity' => 'Up to 350 t/h',
        'icon'     => 'complex',
        'image'    => 'assets/images/hero-quarry.jpg',
    ],
    [
        'id'       => 'ms-series',
        'cat'      => 'crawler',
        'series'   => 'MS / MSZ Series',
        'title'    => 'Tracked scalping and inclined screens',
        'summary'  => 'Multi-deck screening units built for high-volume separation of aggregates, ore, and soil.',
        'capacity' => 'Up to 600 t/h',
        'icon'     => 'screen',
        'image'    => 'assets/images/screening-plant.jpg',
    ],
    [
        'id'       => 'cj-series',
        'cat'      => 'wheeled',
        'series'   => 'CJ Series',
        'title'    => 'Wheel-mounted jaw crushing plants',
        'summary'  => 'Road-towable crushing stations combining rapid highway relocation with compact site setup.',
        'capacity' => 'Up to 320 t/h',
        'icon'     => 'wheel',
        'image'    => 'assets/images/wheel-crusher.jpg',
    ],
    [
        'id'       => 'sj-series',
        'cat'      => 'modular',
        'series'   => 'SJ / SC / SI Series',
        'title'    => 'Modular crushing plants',
        'summary'  => 'Skid-mounted jaw, impact, and cone stations designed for fast foundation-free assembly.',
        'capacity' => '150 to 500 t/h',
        'icon'     => 'modular',
        'image'    => 'assets/images/modular-plant.jpg',
    ],
    [
        'id'       => 'ldt-series',
        'cat'      => 'washing',
        'series'   => 'LDT / SSF Series',
        'title'    => 'Washing and dewatering plants',
        'summary'  => 'Closed-loop aggregate rinsing, fines recovery, and high-frequency dewatering screens.',
        'capacity' => 'Up to 250 t/h',
        'icon'     => 'washing',
        'image'    => 'assets/images/washing-plant.jpg',
    ],
    [
        'id'       => 'dust-series',
        'cat'      => 'dust',
        'series'   => 'DX Series',
        'title'    => 'Dust extraction systems',
        'summary'  => 'Industrial pulse-jet filtration and spray suppression keeping quarry operations compliant.',
        'capacity' => 'Custom airflow',
        'icon'     => 'dust',
        'image'    => 'assets/images/dust-extraction.jpg',
    ],
    [
        'id'       => 'special-series',
        'cat'      => 'special',
        'series'   => 'MBC / MHF Series',
        'title'    => 'Conveyors, feeders, and cabins',
        'summary'  => 'Tracked stackers, trommels, magnetic separators, diesel generators, and operator control cabins.',
        'capacity' => 'Full plant range',
        'icon'     => 'conveyor',
        'image'    => 'assets/images/conveyor-stacker.jpg',
    ],
];

$NEWS = [
    [
        'date'    => 'December 2026',
        'title'   => 'Season greetings to partners and quarry operators worldwide',
        'excerpt' => 'Thank you for trusting our engineering and service teams across demanding aggregate and mining projects this year.',
    ],
    [
        'date'    => 'November 2026',
        'title'   => 'SS3618 Rinser delivers precision sorting with integrated washing',
        'excerpt' => 'Engineered for washed crushed stone lines where clean gradation and low moisture content drive final material quality.',
    ],
    [
        'date'    => 'October 2026',
        'title'   => 'TX4 mobile complex: one machine, one operator, zero rehandling',
        'excerpt' => 'Combining crushing and screening on a single tracked frame cuts fuel consumption and speeds up site mobilization.',
    ],
    [
        'date'    => 'September 2026',
        'title'   => '350 t/h crushing and screening line commissioned in record time',
        'excerpt' => 'Full turnkey delivery including layout engineering, operator training, and telematics onboarding on site.',
    ],
    [
        'date'    => 'August 2026',
        'title'   => 'How to size equipment for hard-rock quarries and recycling',
        'excerpt' => 'Key considerations covering feed size, moisture, abrasiveness, mobility, and closed-circuit screening ratios.',
    ],
    [
        'date'    => 'July 2026',
        'title'   => 'Showcasing next-generation mobile crushers at Central Asia expo',
        'excerpt' => 'Live walk-arounds, service diagnostics, and technical consultations with our engineering specialists.',
    ],
];

$STRENGTHS = [
    [
        'title' => 'Manufacturing and quality control',
        'text'  => 'End-to-end steel fabrication, machining, assembly, and load testing inside our Jiaozuo production base.',
    ],
    [
        'title' => 'Crushing and screening expertise',
        'text'  => 'Process engineers match jaw, impact, cone, and screen configurations directly to your rock profile and output targets.',
    ],
    [
        'title' => 'Service and spare parts',
        'text'  => 'Regional stock of genuine wear liners, belts, bearings, and hydraulic components backed by rapid dispatch.',
    ],
    [
        'title' => 'Presence in four countries',
        'text'  => 'Sales, commissioning, and dealer support hubs spanning key mining and infrastructure corridors.',
    ],
    [
        'title' => 'Documents and certificates',
        'text'  => 'Complete technical manuals, compliance certificates, and factory inspection documentation with every delivery.',
    ],
    [
        'title' => 'Training and commissioning',
        'text'  => 'On-site start-up, operator instruction, and preventive maintenance handover so plants reach rated capacity fast.',
    ],
];
