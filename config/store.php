<?php

return [
    'tax_enabled' => (bool) env('STORE_TAX_ENABLED', true),
    'tax_rate' => (float) env('STORE_TAX_RATE', 0.21),
    'tax_label' => env('STORE_TAX_LABEL', 'IVA (21%)'),
];
