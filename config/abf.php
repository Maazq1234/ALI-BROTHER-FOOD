<?php

return [
    // Site-wide business WhatsApp number (unchanged). Used by the floating button and other pages.
    'whatsapp_number' => env('WHATSAPP_NUMBER', '+923135020472'),

    // Contact page
    'contact_person' => ['name' => 'Ali Qureshi', 'role' => 'Main Contact Person', 'phone' => '03165776251', 'whatsapp' => '+923165776251'],
    'owners' => ['title' => 'BUSINESS OWNERS', 'names' => ['Muhammad Zubair Qureshi', 'Ali Qureshi']],

    // Single Dish Menu: exactly one dish from each of these five categories (admin assigns dishes to a category).
    'single_slots' => ['rice' => 'Rice', 'qorma' => 'Qorma', 'sweet' => 'Sweet', 'drink' => 'Drinks', 'bread' => 'Breads'],
];
