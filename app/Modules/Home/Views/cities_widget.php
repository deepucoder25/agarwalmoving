<?php
$routes = [
    ['slug' => 'delhi',         'name' => 'Delhi',         'mode' => 'ROAD / RAIL'],
    ['slug' => 'karnataka',     'name' => 'Bengaluru',     'mode' => 'ROAD'],
    ['slug' => 'gujarat',       'name' => 'Gujarat',       'mode' => 'ROAD'],
    ['slug' => 'telangana',     'name' => 'Hyderabad',     'mode' => 'ROAD'],
    ['slug' => 'tamil-nadu',    'name' => 'Chennai',       'mode' => 'ROAD / RAIL'],
    ['slug' => 'uttar-pradesh', 'name' => 'Uttar Pradesh', 'mode' => 'ROAD / RAIL'],
    ['slug' => 'goa',           'name' => 'Goa',           'mode' => 'ROAD'],
    ['slug' => 'rajasthan',     'name' => 'Rajasthan',     'mode' => 'ROAD'],
];
$more = ['maharashtra' => 'Maharashtra', 'kerala' => 'Kerala', 'punjab' => 'Punjab', 'haryana' => 'Haryana'];
?>
<section class="ag-sec ag-board-sec">
    <div class="container">
        <div class="ag-center-head" data-reveal>
            <span class="ag-eyebrow">06 &mdash; Where we go</span>
            <h2>Now departing from <em>Navi Mumbai</em>.</h2>
        </div>

        <div class="ag-board" data-reveal>
            <div class="ag-board-head">
                <span><i class="fa-solid fa-truck-fast"></i> DEPARTURES</span>
                <span class="ag-board-clock" data-ag-clock>--:--</span>
            </div>
            <div class="ag-board-row ag-board-labels" aria-hidden="true">
                <span>FROM</span><span>DESTINATION</span><span class="ag-hide-sm">MODE</span><span>STATUS</span>
            </div>
            <?php foreach ($routes as $i => $rt): ?>
                <a href="<?= site_url('city/' . $rt['slug']) ?>" class="ag-board-row">
                    <span class="ag-board-from">NAVI MUMBAI</span>
                    <span class="ag-flap" data-flap="<?= esc(strtoupper($rt['name'])) ?>"><?= esc(strtoupper($rt['name'])) ?></span>
                    <span class="ag-board-mode ag-hide-sm"><?= esc($rt['mode']) ?></span>
                    <span class="ag-board-status"><i></i> BOOKING OPEN</span>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="ag-board-more" data-reveal>
            <span class="ag-hand">also going to &rarr;</span>
            <?php foreach ($more as $slug => $name): ?>
                <a href="<?= site_url('city/' . $slug) ?>"><?= esc($name) ?></a>
            <?php endforeach; ?>
            <a href="<?= site_url('city') ?>" class="ag-board-all">All locations <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
