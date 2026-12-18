<section class="ag-sec ag-services-sec">
    <div class="container">
        <div class="ag-center-head" data-reveal>
            <span class="ag-eyebrow">01 &mdash; Services</span>
            <h2>Our <em>Services</em></h2>
            <p class="ag-svc-intro">Whatever you're moving, at home, at work or across the world, we have a service for it.</p>
        </div>

        <div class="ag-svc-grid">
            <?php foreach ($services as $i => $srv): ?>
                <a href="<?= site_url('services/' . $srv['slug']) ?>" class="ag-svc" data-reveal style="--d:<?= number_format(($i % 4) * 0.06, 2) ?>s">
                    <div class="ag-svc-head">
                        <span class="ag-svc-icon"><i class="fa-solid <?= esc($srv['icon']) ?>"></i></span>
                        <h3><?= esc($srv['title']) ?></h3>
                    </div>
                    <p><?= esc($srv['blurb'] ?? $srv['desc']) ?></p>
                    <span class="ag-svc-more">Learn more <i class="fa-solid fa-arrow-right"></i></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
