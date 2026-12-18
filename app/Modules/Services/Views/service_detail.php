<?php
// The long text for each service lives in content/<slug>.php.
// That file sets $keyfacts and $faqs and prints the article HTML.
$keyfacts = [];
$faqs     = [];
$contentFile = __DIR__ . '/content/' . $service['slug'] . '.php';
ob_start();
if (is_file($contentFile)) {
    include $contentFile;
} else {
    echo '<p>' . esc($service['desc']) . '</p>';
}
$body = ob_get_clean();

if ($keyfacts) {
    $facts = '<ul class="ag-keyfacts">';
    foreach ($keyfacts as [$label, $text]) {
        $facts .= '<li><b>' . esc($label) . '</b>' . esc($text) . '</li>';
    }
    $body = $facts . '</ul>' . $body;
}

// Photo at the top of each service page: [file in assets/img/moves, alt text, caption]
$photos = [
    'home-relocation'               => ['packed-household-goods-before-loading', 'Cartons, wrapped furniture and mattresses packed in a room, ready to be loaded', 'A home packed and ready for loading: cartons, wrapped furniture and mattresses.'],
    'domestic-shifting'             => ['household-goods-loaded-in-container', 'Household cartons and wrapped furniture loaded inside a closed container truck', 'Goods loaded in a closed container for a move to another city.'],
    'fragile-item-moving'           => ['packed-refrigerator-loaded-in-truck', 'Refrigerator in its carton and a mattress wrapped in plastic, loaded upright in a truck', 'A refrigerator packed in its carton and loaded upright, next to a wrapped mattress.'],
    'fine-art-moving'               => ['tall-furniture-packed-in-corrugated-sheet', 'Tall flat items packed in corrugated sheet and stretch film, standing upright', 'Tall, flat pieces packed in corrugated sheet and stretch film before loading.'],
    'office-relocation'             => ['furniture-and-chairs-loaded-in-container', 'Office chair, ladder and wrapped panels loaded in a container truck', 'Chairs, panels and equipment loaded together in one container.'],
    'corporate-shifting'            => ['crew-checking-inventory-list', 'Crew member and customer checking the inventory list next to packed furniture', 'Checking the inventory list against the packed items before they leave.'],
    'international-moving-services' => ['container-truck-loading-cartons', 'Cartons and packed furniture being loaded at the back of a container truck', 'Cartons being loaded into a container.'],
    'courier-and-cargo-services'    => ['cartons-loaded-in-truck', 'Labelled cartons stacked inside a truck', 'Labelled cartons stacked in the truck for delivery.'],
    'luggage-delivery'              => ['cartons-and-bags-packed-in-living-room', 'Cartons, bags and wrapped items packed and waiting in a living room', 'Bags and cartons packed and waiting for pickup.'],
    'warehouse-storage-services'    => ['stacked-cartons-in-storage', 'Sealed cartons stacked in a storage area', 'Sealed cartons stacked in storage.'],
];
$photo = $photos[$service['slug']] ?? null;

$sidenav = array_map(fn ($s) => [$s['title'], site_url('services/' . $s['slug']), $s['icon'], $s['slug'] === $service['slug']], $allServices);
?>
<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Services', site_url('services')], [$service['title'], null]],
    'heading' => esc($service['h1'] ?? $service['title']),
    'lead'    => $service['desc'],
]) ?>

<?= view('Modules\Template\Views\article', [
    'top'       => $photo ? view('Modules\Template\Views\photo', ['name' => $photo[0], 'alt' => $photo[1], 'caption' => $photo[2]]) : '',
    'body'      => $body,
    'faqs'      => $faqs,
    'faqTitle'  => 'Questions about ' . mb_strtolower($service['title']),
    'sidenav'   => $sidenav,
    'sideTitle' => 'All services',
    'updated'   => 'December 2026',
    'phone'        => $phone ?? '',
    'whatsapphtml' => $whatsapphtml ?? '',
]) ?>

<script type="application/ld+json"><?= json_encode([
    '@context'    => 'https://schema.org',
    '@type'       => 'Service',
    'name'        => $service['title'],
    'serviceType' => $service['title'],
    'description' => $service['desc'],
    'url'         => site_url('services/' . $service['slug']),
    'areaServed'  => 'IN',
    'provider'    => [
        '@type'     => 'MovingCompany',
        'name'      => $company3 ?? '',
        'telephone' => $phone ?? '',
        'address'   => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => $address1 ?? '',
            'addressLocality' => $addressRegion ?? '',
            'postalCode'      => $postalCode ?? '',
            'addressRegion'   => $companystate ?? '',
            'addressCountry'  => 'IN',
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
