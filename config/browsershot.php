<?php

return [
    /*
     * Absolute path to the Node.js binary Browsershot shells out to.
     * Leave null to let Browsershot fall back to the default lookup.
     */
    'node_binary' => env('BROWSERSHOT_NODE_BINARY'),

    /*
     * Absolute path to the Chrome/Chromium executable Puppeteer should
     * launch. Leave null to use Puppeteer's own bundled Chromium.
     */
    'chrome_path' => env('BROWSERSHOT_CHROME_PATH'),
];
