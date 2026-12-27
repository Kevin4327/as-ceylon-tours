<?php
declare(strict_types=1);

/**
 * A S Ceylon Tours — Site Configuration
 * Keep unknown details configurable here for easy updates by the owner.
 */
return [
    'brand_name'      => 'A S Ceylon Tours',
    'sub_brand'       => 'Bentota – Fishing Tours & River Safari',
    'contact_person'  => 'P. Gamini De Alwis',
    'phone_display'   => '+94 77 160 2820',
    'phone_href'      => '+94771602820',
    'whatsapp_number' => '94771602820',
    'location'        => 'Bentota, Sri Lanka',
    'experience_years'=> '20+',

    // Configurable business email — update once the official domain email is ready
    'contact_email'   => 'info@asceylontours.example',
    'email_configured'=> false, // Set to true once real SMTP / business email is configured on cPanel

    // Optional Google Maps embed URL — paste exact Google Business Profile embed URL when confirmed
    'google_maps_embed_url' => '',

    // Optional social links — add only verified URLs when provided
    'social' => [
        // 'facebook'  => '',
        // 'instagram' => '',
        // 'tripadvisor' => '',
    ],

    // Supported languages (English is default)
    'default_lang'    => 'en',
    'supported_langs' => ['en', 'de', 'ru'],
    'lang_labels'     => [
        'en' => ['code' => 'EN', 'name' => 'English', 'locale' => 'en_US', 'hreflang' => 'en'],
        'de' => ['code' => 'DE', 'name' => 'Deutsch', 'locale' => 'de_DE', 'hreflang' => 'de'],
        'ru' => ['code' => 'RU', 'name' => 'Русский', 'locale' => 'ru_RU', 'hreflang' => 'ru'],
    ],

    'copyright_year'  => '2026',
];
