<?php

return [
    'business' => [
        'name' => env('TICKET_BUSINESS_NAME', "Lupe's Lunch"),
        'legal_name' => env('TICKET_BUSINESS_LEGAL', "Lupe's Lunch C.A."),
        'tax_id' => env('TICKET_BUSINESS_TAX', 'J-501282528'),
        'address' => env('TICKET_BUSINESS_ADDRESS', 'Caracas, Venezuela'),
        'phone' => env('TICKET_BUSINESS_PHONE', '+58 412-3773433'),
        'website' => env('TICKET_BUSINESS_WEB', 'instagram.com/lupeslunch'),
    ],
    'location' => [
        'store_id' => env('TICKET_STORE_ID', 'SUC-01'),
        'register_id' => env('TICKET_REGISTER_ID', 'POS-01'),
    ],
    'footer' => [
        'message' => env('TICKET_FOOTER_MESSAGE', 'Gracias por tu compra.'),
        'policy' => env('TICKET_FOOTER_POLICY', 'Cambios dentro de los primeros 3 días con factura.'),
        'qr_url' => env('TICKET_FOOTER_QR', 'https://ventasempanadas.test'),
    ],
];
