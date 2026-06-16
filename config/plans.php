<?php
return [
    'basic' => [
        'name'         => 'Basic',
        'description'  => 'Shared amenities, standard furnishings',
        'price'        => 500,
        'stripe_price' => env('STRIPE_PRICE_BASIC'),
        'features'     => [
            'Private room',
            'Shared bathroom',
            'Basic Wi-Fi (20Mbps)',
            'Community kitchen access',
            'Monthly housekeeping',
        ],
        'color'        => 'slate',
    ],
    'standard' => [
        'name'         => 'Standard',
        'description'  => 'En-suite bathroom, improved furnishings',
        'price'        => 900.00,
        'stripe_price' => env('STRIPE_PRICE_STANDARD'),
        'features'     => [
            'Private room + en-suite',
            'High-speed Wi-Fi (100Mbps)',
            'Mini refrigerator',
            'Smart TV included',
            'Bi-weekly housekeeping',
            'Laundry access',
        ],
        'color'        => 'blue',
    ],
    'premium' => [
        'name'         => 'Premium',
        'description'  => 'Luxury suite with full amenities',
        'price'        => 1200,
        'stripe_price' => env('STRIPE_PRICE_PREMIUM'),
        'features'     => [
            'Luxury suite',
            'Private balcony',
            'Gigabit Wi-Fi (1Gbps)',
            'Full kitchen access',
            'Daily housekeeping',
            'Gym & pool access',
            'Concierge service',
            'Dedicated parking spot',
        ],
        'color'        => 'amber',
    ],
];