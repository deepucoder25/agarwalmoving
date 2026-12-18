<?php
$steps = [
    ['icon' => 'fa-comments',        'title' => 'Say hello',        'desc' => 'Call, WhatsApp or fill the form. Tell us what, where and when.'],
    ['icon' => 'fa-clipboard-list',  'title' => 'Free survey',      'desc' => 'We check your goods and give a clear, written quote.'],
    ['icon' => 'fa-box-open',        'title' => 'Pack & load',      'desc' => 'Every item wrapped, labelled and loaded with care.'],
    ['icon' => 'fa-key',             'title' => 'Unload & settle',  'desc' => 'Delivered to your door and placed where you want it.'],
];
?>
<section class="ag-sec ag-road-sec" id="agRoad">
    <div class="container">
        <div class="ag-center-head" data-reveal>
            <span class="ag-eyebrow">03 &mdash; How it works</span>
            <h2>Four stops between <em>here</em> and <em>home</em>.</h2>
        </div>

        <div class="ag-road-wrap">
            <ol class="ag-signs">
                <?php foreach ($steps as $i => $s): ?>
                    <li class="ag-sign" data-reveal style="--d:<?= number_format($i * 0.12, 2) ?>s">
                        <div class="ag-sign-board">
                            <span class="ag-sign-km">KM <?= $i * 25 ?></span>
                            <i class="fa-solid <?= $s['icon'] ?>"></i>
                            <h3><?= esc($s['title']) ?></h3>
                            <p><?= esc($s['desc']) ?></p>
                        </div>
                        <span class="ag-sign-post" aria-hidden="true"></span>
                    </li>
                <?php endforeach; ?>
            </ol>
            <div class="ag-road" aria-hidden="true">
                <span class="ag-road-dash"></span>
                <span class="ag-road-truck"><i class="fa-solid fa-truck-moving"></i></span>
                <span class="ag-road-flag"><i class="fa-solid fa-house-chimney"></i></span>
            </div>
        </div>
    </div>
</section>
