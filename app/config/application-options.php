<?php
declare(strict_types=1);

$regions = ResourceBundle::create('en', 'ICUDATA-region');
$countries = $regions instanceof ResourceBundle ? $regions->get('Countries') : null;
if (!$countries instanceof ResourceBundle) {
    throw new RuntimeException('PHP intl country data is unavailable.');
}

$countryCodes = [];
foreach ($countries as $code => $_name) {
    if (preg_match('/^[A-Z]{2}$/D', (string) $code) === 1
        && !in_array($code, ['EU', 'EZ', 'QO', 'UN', 'XA', 'XB', 'ZZ'], true)) {
        $countryName = Locale::getDisplayRegion('und_' . $code, 'en');
        if ($countryName !== '' && strtoupper($countryName) !== $code) {
            $countryCodes[] = $code;
        }
    }
}
sort($countryCodes);

return [
    'countries' => $countryCodes,
    'languages' => [
        'en', 'zh', 'hi', 'es', 'fr', 'ar', 'bn', 'ru', 'pt', 'ur',
        'id', 'de', 'ja', 'pcm', 'mr', 'te', 'tr', 'ta', 'yue', 'vi',
    ],
    'positions' => [
        'hospitality' => [
            'hotel_receptionist',
            'hotel_reservations_agent',
            'room_attendant',
            'housekeeping_manager',
            'hotel_cleaning_agent',
            'hotel_bellhop',
            'hotel_multi_skilled_employee',
            'hotel_waiter',
            'housekeeping_supervisor',
            'hotel_maintenance_agent',
        ],
        'catering' => [
            'head_chef',
            'sous_chef',
            'cook',
            'commis_chef',
            'kitchen_assistant',
            'food_preparer',
            'dishwasher',
            'waiter',
            'restaurant_manager',
            'institutional_catering_employee',
        ],
        'warehouse' => [
            'warehouse_agent',
            'order_picker',
            'warehouse_handler',
            'storekeeper',
            'forklift_operator',
            'receiving_agent',
            'shipping_agent',
            'logistics_employee',
            'inventory_manager',
            'warehouse_manager',
        ],
    ],
];
