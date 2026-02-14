<?php

return [
    'currency' => 'SDG',
    'pin_lock_minutes' => (int) env('PETROTRACK_PIN_LOCK_MINUTES', 15),
    'pin_max_failed_attempts' => (int) env('PETROTRACK_PIN_MAX_FAILED_ATTEMPTS', 3),

    /*
     * Single password required to access the admin panel (after login with an admin account).
     * Set ADMIN_ACCESS_PASSWORD in .env. If empty, only the admin role is required.
     */
    'admin_access_password' => env('ADMIN_ACCESS_PASSWORD', ''),

    /*
     * Company bank accounts shown to customers for wallet top-up transfer.
     * Add one or more accounts; customers will transfer here and attach proof in deposit request.
     */
    'bank_accounts' => [
        [
            'bank_name' => env('PETROTRACK_BANK_NAME', 'بنك السودان المركزي'),
            'account_name' => env('PETROTRACK_ACCOUNT_NAME', 'شركة بتروتراك'),
            'account_number' => env('PETROTRACK_ACCOUNT_NUMBER', '1234567890'),
            'currency' => 'SDG',
        ],
    ],
];
