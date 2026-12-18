<?php
$years = (int) preg_replace('/\D/', '', (string) ($experience ?? '0'));
?>
<section class="ag-sec ag-story">
    <div class="container ag-story-grid">
        <div class="ag-story-art" data-reveal>
            <div class="ag-postcard">
                <div class="ag-postcard-img ag-postcard-photo">
                    <picture>
                        <source media="(max-width: 575px)" srcset="<?= base_url('assets/img/moves/crew-loading-packed-furniture-into-truck-sm.webp') ?>" width="520" height="390">
                        <img src="<?= base_url('assets/img/moves/crew-loading-packed-furniture-into-truck.webp') ?>" alt="Our crew loading packed furniture into a container truck" width="899" height="674" loading="lazy" decoding="async">
                    </picture>
                </div>
                <p class="ag-hand">on the road since <?= esc($startYear ?? '') ?> &rarr;</p>
            </div>
            <div class="ag-passport" aria-hidden="true">
                <span>EST.</span>
                <b><?= esc($startYear ?? '') ?></b>
                <span>NAVI MUMBAI</span>
            </div>
            <span class="ag-tape" aria-hidden="true"></span>
        </div>

        <div class="ag-story-copy">
            <span class="ag-eyebrow" data-reveal>02 &mdash; Our story</span>
            <h2 data-reveal>Started with one truck.<br><em>Now we cross borders.</em></h2>
            <p data-reveal>
                Our journey in the moving industry began in <?= esc($startYear ?? '') ?>. Since then we've helped families and
                companies move across the city, across India and overseas, from our base in Airoli, Navi Mumbai.
            </p>

            <ol class="ag-timeline" data-reveal>
                <li><b><?= esc($startYear ?? '') ?></b><span>Started local household shifting in Mumbai &amp; Navi Mumbai</span></li>
                <li><b>Growth</b><span>Added office moves, vehicle transport, storage and pan-India routes</span></li>
                <li><b>Today</b><span><?= esc($company3 ?? '') ?>: domestic &amp; international relocation</span></li>
            </ol>

            <a href="<?= site_url('about') ?>" class="ag-textlink" data-reveal>Read the full story <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
