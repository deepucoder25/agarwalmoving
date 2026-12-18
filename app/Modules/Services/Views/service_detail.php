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

$sidenav = array_map(fn ($s) => [$s['title'], site_url('services/' . $s['slug']), $s['icon'], $s['slug'] === $service['slug']], $allServices);
?>
<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Services', site_url('services')], [$service['title'], null]],
    'heading' => esc($service['h1'] ?? $service['title']),
    'lead'    => $service['desc'],
]) ?>

<?= view('Modules\Template\Views\article', [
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
