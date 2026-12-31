<?php
return [
    'ready' => false,
    'reading' => 501,
    'sun' => 0, // Direct PDF disabled. Enter a whole rupee price only if available.
    'payee' => '', // Exact display name in Paytm. Empty disables QR payments.
    'notify' => '', // Optional email for generic notifications via PHP mail()
];
