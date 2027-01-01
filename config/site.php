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
    'location'        => 'Cinnamon Beach, Bentota 80500, Sri Lanka',
    'experience_years'=> '20+',

    // Public business email (forwards via cPanel) & direct form recipients
    'contact_email'           => 'info@asceylontours.com',
    'contact_recipient_email' => 'gaminialvis23@gmail.com',
    'contact_cc_email'        => 'kevindoesclasses@gmail.com', // Temporary monitoring copy — clear to '' when done
    'email_configured'        => true,

    // Verified Google Business Profile & Maps embed
    'google_profile_url'    => 'https://share.google/kGqXWLt73vLC6D3kG',
    'google_maps_embed_url' => 'https://maps.google.com/maps?q=Cinnamon+Bentota+Beach,+Bentota,+Sri+Lanka&z=15&output=embed',

    // Preferred production origin & optional GA4 measurement ID (leave empty until owner provides)
    'canonical_origin'      => 'https://asceylontours.com',
    'ga4_measurement_id'    => '',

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
