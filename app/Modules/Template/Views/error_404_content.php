<section class="ag-404">
    <div class="container">
        <p class="ag-404-code" aria-hidden="true">404</p>
        <h1>Page not found</h1>
        <p>
            <?php if (ENVIRONMENT !== 'production') : ?>
                <?= nl2br(esc($errorMessage ?? '')) ?>
            <?php else : ?>
                The page you asked for is not here. It may have moved, or the link may be wrong.
            <?php endif; ?>
        </p>
        <a href="<?= site_url('/') ?>" class="ag-btn ag-btn-red"><span>Go to the homepage</span> <i class="fa-solid fa-house"></i></a>
        <ul class="ag-chips">
            <li><a class="ag-chip" href="<?= site_url('services') ?>"><i class="fa-solid fa-truck"></i> Services</a></li>
            <li><a class="ag-chip" href="<?= site_url('tracking') ?>"><i class="fa-solid fa-location-crosshairs"></i> Track shipment</a></li>
            <li><a class="ag-chip" href="<?= site_url('contact') ?>"><i class="fa-solid fa-phone"></i> Contact us</a></li>
        </ul>
    </div>
</section>
