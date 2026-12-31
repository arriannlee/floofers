<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Automatic Catalogue Restoration
    |--------------------------------------------------------------------------
    |
    | When enabled, soft-deleted products and variants are returned to their
    | archived state every midnight (Europe/London). This only ever happens
    | when APP_ENV is "demo", whatever this flag is set to.
    |
    */

    'auto_restore' => (bool) env('DEMO_AUTO_RESTORE', false),

];
