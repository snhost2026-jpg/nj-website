<?php

return [
    // Centralized NJ Interiors brand & contact configuration.
    // Verified phone, WhatsApp, email, and social URLs can be set here or in Admin > Site Settings.
    'brand' => [
        'name' => 'NJ Interiors',
        'established' => '2016',
        'creativeDirector' => 'Nitesh Jangda',
        'directorDesignation' => 'Creative Director',
        'location' => 'Bhubaneswar, Odisha, India',
        'primaryTagline' => 'Crafting Luxury with Care.',
        'secondaryTagline' => 'Designing Dreams. Creating Beautiful Spaces.',
        'phonePrimary' => null,
        'phoneSecondary' => null,
        'whatsappNumber' => null, // Digits with country code when verified, e.g. '91XXXXXXXXXX'
        'email' => null,
        'workingHours' => 'Mon – Sat · 10:00 AM – 7:30 PM',
        'address' => 'Bhubaneswar, Odisha, India',
        'mapEmbedUrl' => 'https://www.google.com/maps?q=Bhubaneswar,Odisha,India&output=embed',
        'facebookUrl' => null,
        'instagramUrl' => null,
        'youtubeUrl' => 'https://youtube.com/@njinterior?si=CSDnX5CNcE3Jo8g8',
    ],

    'adminEmail' => '',
    'senderEmail' => 'noreply@njinteriors.local',
    'senderName' => 'NJ Interiors',

    // Upload constraints (used by models & admin forms)
    'upload.maxSize' => 8 * 1024 * 1024,
    'upload.extensions' => 'png, jpg, jpeg, webp',

    // Fixed vocabularies used across the frontend & admin
    'heroRooms' => ['Living Lounge', 'Master Bedroom', 'Modular Kitchen', 'Executive Office'],
    'lightingModes' => [
        'warm' => 'Warm Evening 2700K',
        'daylight' => 'Natural Daylight',
        'noir' => 'Noir Lounge Mood',
    ],
    'propertyTypes' => [
        '1BHK' => ['label' => '1 BHK Apartment', 'area' => 550, 'factor' => 1.00],
        '2BHK' => ['label' => '2 BHK Apartment', 'area' => 950, 'factor' => 1.00],
        '3BHK' => ['label' => '3 BHK Apartment', 'area' => 1400, 'factor' => 1.04],
        '4BHK/Villa' => ['label' => '4 BHK / Villa', 'area' => 2400, 'factor' => 1.10],
        'Commercial Office' => ['label' => 'Commercial Office', 'area' => 1800, 'factor' => 0.92],
    ],
    'budgetRanges' => [
        'Under ₹5 Lakhs' => 'Under ₹5 Lakhs',
        '₹5 – 10 Lakhs' => '₹5 – 10 Lakhs',
        '₹10 – 20 Lakhs' => '₹10 – 20 Lakhs',
        '₹20 – 35 Lakhs' => '₹20 – 35 Lakhs',
        '₹35 Lakhs+' => '₹35 Lakhs+',
    ],
    'projectCategories' => [
        'Residential',
        'Commercial',
        'Modular Kitchens',
        'Custom Furniture',
        'Architectural Metalwork',
        'Turnkey Solutions',
        'Kitchens',
        'Bedrooms',
        'Furniture',
        'Ceilings',
        'CNC & Jali',
    ],
];
