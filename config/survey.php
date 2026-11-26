<?php

return [
    // Anket sayfasina erisime izin verilen IP/subnet listesi (virgul ile ayrilmis).
    // Ornek: "172.16.14.0/24,10.0.0.5"
    'allowed_subnets' => env('SURVEY_ALLOWED_SUBNETS', '172.16.14.0/24'),
];
