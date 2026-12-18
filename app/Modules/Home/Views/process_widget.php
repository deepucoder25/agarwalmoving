<?php
$steps = [
    ['icon' => 'bi-chat-square-text-fill',        'title' => 'Say hello',        'desc' => 'Call, WhatsApp or fill the form. Tell us what, where and when.'],
    ['icon' => 'bi-card-checklist',  'title' => 'Free survey',      'desc' => 'We check your goods and give a clear, written quote.'],
    ['icon' => 'bi-box-seam-fill',        'title' => 'Pack & load',      'desc' => 'Every item wrapped, labelled and loaded with care.'],
    ['icon' => 'bi-key-fill',         'title' => 'Unload & settle',  'desc' => 'Delivered to your door and placed where you want it.'],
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
                    <li class="ag-sign" data-reveal>
                        <div class="ag-sign-board">
                            <span class="ag-sign-km">STEP <?= $i + 1 ?></span>
                            <i class="bi <?= $s['icon'] ?>"></i>
                            <h3><?= esc($s['title']) ?></h3>
                            <p><?= esc($s['desc']) ?></p>
                        </div>
                        <span class="ag-sign-post" aria-hidden="true"></span>
                    </li>
                <?php endforeach; ?>
            </ol>
            <div class="ag-road" aria-hidden="true">
                <span class="ag-road-dash"></span>
                <span class="ag-road-truck"><i class="bi bi-truck"></i></span>
                <span class="ag-road-flag"><i class="bi bi-house-fill"></i></span>
            </div>
        </div>
    </div>
</section>
