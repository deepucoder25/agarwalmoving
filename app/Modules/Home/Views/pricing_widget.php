<?php
/*
 * Indicative price ranges (INR). Edit here to update the home-page table.
 * Each row: home size => [within city, up to 500 km, 500-1000 km, 1000+ km]
 */
$distances = [
    ['label' => 'Within city',   'sub' => 'Local shifting'],
    ['label' => 'Up to 500 km',  'sub' => 'e.g. Mumbai → Pune, Goa'],
    ['label' => '500–1000 km',   'sub' => 'e.g. Mumbai → Hyderabad'],
    ['label' => '1000 km +',     'sub' => 'e.g. Mumbai → Delhi'],
];
$prices = [
    ['size' => '1 RK',          'note' => 'Single room',      'rates' => ['2,500 – 6,000',   '7,000 – 14,000',  '10,000 – 20,000', '14,000 – 25,000']],
    ['size' => '1 BHK',         'note' => 'Most booked',      'rates' => ['4,000 – 9,000',   '10,000 – 20,000', '14,000 – 26,000', '18,000 – 32,000'], 'hot' => true],
    ['size' => '2 BHK',         'note' => 'Family home',      'rates' => ['6,000 – 14,000',  '14,000 – 28,000', '20,000 – 36,000', '25,000 – 45,000']],
    ['size' => '3 BHK',         'note' => 'Large home',       'rates' => ['9,000 – 20,000',  '20,000 – 38,000', '28,000 – 48,000', '35,000 – 60,000']],
    ['size' => '4 BHK / Villa', 'note' => 'Full household',   'rates' => ['14,000 – 28,000', '28,000 – 50,000', '38,000 – 65,000', '48,000 – 80,000']],
];
?>
<section class="ag-sec ag-price-sec">
    <div class="container">
        <div class="ag-split-head" data-reveal>
            <div>
                <span class="ag-eyebrow">05 &mdash; Pricing</span>
                <h2>What a move<br><em>usually costs.</em></h2>
            </div>
            <p>Packing, loading, transport and unloading included. Your exact price comes after a free survey, in writing.</p>
        </div>

        <div class="ag-price-wrap" data-reveal>
            <table class="ag-price-table">
                <thead>
                    <tr>
                        <th scope="col">Home size</th>
                        <?php foreach ($distances as $d): ?>
                            <th scope="col"><?= esc($d['label']) ?><small><?= esc($d['sub']) ?></small></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prices as $p): ?>
                        <tr<?= !empty($p['hot']) ? ' class="is-hot"' : '' ?>>
                            <th scope="row">
                                <b><?= esc($p['size']) ?></b>
                                <small><?= esc($p['note']) ?></small>
                            </th>
                            <?php foreach ($p['rates'] as $rate): ?>
                                <td><span class="ag-rupee">&#8377;</span><?= esc($rate) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="ag-price-foot" data-reveal>
            <p><i class="fa-solid fa-circle-info"></i> Indicative ranges. Final cost depends on volume of goods, floor &amp; lift access, packing material and date. GST and transit insurance extra.</p>
            <button type="button" class="ag-btn ag-btn-red" data-bs-toggle="modal" data-bs-target="#qteModal"><span>Get exact quote</span> <i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </div>
</section>
