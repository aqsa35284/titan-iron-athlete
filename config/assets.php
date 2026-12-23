<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Active Asset Mode
    |--------------------------------------------------------------------------
    |
    | Controls whether the application serves placeholder or real production
    | media assets. Change ASSET_MODE in .env to "real" when final photography
    | and extracted 360-degree rotation frames are placed under public/assets/real.
    |
    */
    'mode' => env('ASSET_MODE', 'placeholder'),

    'allowed_modes' => ['placeholder', 'real'],

    'hero_frame_count' => (int) env('HERO_FRAME_COUNT', 120),

    'hero_frame_prefix' => 'frame-',

    'hero_frame_extension' => 'webp',
];
