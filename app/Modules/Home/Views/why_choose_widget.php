<?php
$advantages = [
    ['title' => 'Insured transit',         'desc' => 'Transit insurance options so your belongings are covered on the road and overseas.'],
    ['title' => 'Dates we actually keep',  'desc' => 'Committed pickup and delivery dates, with updates at every stage of the move.'],
    ['title' => 'Prices in writing',       'desc' => 'A clear written quote up front. No surprise packing or handling charges later.'],
    ['title' => 'Careful, trained crew',   'desc' => 'Packers who know how to handle TVs, glassware, wardrobes and heavy furniture.'],
    ['title' => 'Customs, sorted',         'desc' => 'For overseas moves we take care of documentation, customs and air or sea freight.'],
    ['title' => 'A real person, 24x7',     'desc' => 'Call any time for bookings and updates and talk to our team, not a bot.'],
];
?>
<section class="ag-sec ag-why-sec">
    <div class="container ag-why-grid">
        <div class="ag-why-side">
            <span class="ag-eyebrow ag-eyebrow-gold" data-reveal>04 &mdash; Why us</span>
            <h2 data-reveal>Six promises<br>we <em>keep</em>.</h2>
            <p class="ag-hand ag-why-note" data-reveal>the honest bits &darr;</p>
            <button type="button" class="ag-btn ag-btn-gold" data-bs-toggle="modal" data-bs-target="#qteModal" data-reveal><span>Get free quote</span> <i class="fa-solid fa-arrow-right"></i></button>
        </div>
        <ol class="ag-promises">
            <?php foreach ($advantages as $i => $w): ?>
                <li class="ag-promise" data-reveal style="--d:<?= number_format($i * 0.06, 2) ?>s">
                    <span class="ag-promise-no"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <div>
                        <h3><?= esc($w['title']) ?></h3>
                        <p><?= esc($w['desc']) ?></p>
                    </div>
                    <i class="fa-solid fa-arrow-right ag-promise-arrow" aria-hidden="true"></i>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
