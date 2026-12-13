<?php

declare(strict_types=1);

$configPath = $argv[1] ?? __DIR__ . '/business.example.json';
if (!is_readable($configPath)) {
    fwrite(STDERR, "Usage: php generate.php business.json\n");
    exit(2);
}

$config = json_decode((string) file_get_contents($configPath), true, 512, JSON_THROW_ON_ERROR);

foreach (['name', 'url', 'telephone', 'address'] as $required) {
    if (empty($config[$required])) {
        fwrite(STDERR, "Missing required field: {$required}\n");
        exit(2);
    }
}

$address = $config['address'];
$schema = [
    '@context' => 'https://schema.org',
    '@type' => $config['type'] ?? 'LocalBusiness',
    '@id' => rtrim($config['url'], '/') . '/#organization',
    'name' => $config['name'],
    'url' => $config['url'],
    'telephone' => $config['telephone'],
    'email' => $config['email'] ?? null,
    'priceRange' => $config['priceRange'] ?? null,
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => $address['street'] ?? '',
        'addressLocality' => $address['city'] ?? '',
        'addressRegion' => $address['state'] ?? '',
        'postalCode' => $address['postalCode'] ?? '',
        'addressCountry' => 'IN',
    ],
    'geo' => isset($config['geo']) ? [
        '@type' => 'GeoCoordinates',
        'latitude' => $config['geo']['latitude'],
        'longitude' => $config['geo']['longitude'],
    ] : null,
    'hasMap' => $config['googleMapsUrl'] ?? null,
    'areaServed' => $config['areaServed'] ?? null,
    'sameAs' => $config['sameAs'] ?? [],
];

$opening = [];
foreach ($config['hours'] ?? [] as $slot) {
    $opening[] = [
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => $slot['days'],
        'opens' => $slot['opens'],
        'closes' => $slot['closes'],
    ];
}
$schema['openingHoursSpecification'] = $opening ?: null;

$schema = array_filter($schema, static fn ($value): bool => $value !== null && $value !== []);

echo '<script type="application/ld+json">' . PHP_EOL;
echo json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
echo '</script>' . PHP_EOL;
