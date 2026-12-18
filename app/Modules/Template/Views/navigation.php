<?php
$navServices = (new \Modules\Services\Models\ServiceModel())->getAll();
$telLink     = 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? '');
$page        = $page ?? '';
$isActive    = static fn(bool $cond): string => $cond ? 'is-active' : '';
?>
<a class="ag-skip" href="#main">Skip to content</a>

<!-- Top strip -->
<div class="ag-strip">
    <div class="container ag-strip-inner">
        <?php // City pages show the city being served; every other page shows the office location ?>
        <p class="ag-strip-note"><span class="ag-dot"></span> Open 24x7 &middot; <?= !empty($cityName) ? 'Serving ' . esc($cityName) . (!empty($stateName) && $stateName !== $cityName ? ', ' . esc($stateName) : '') : 'Airoli, Navi Mumbai' ?></p>
        <div class="ag-strip-links">
            <a href="<?= esc($telLink) ?>"><i class="bi bi-telephone-fill"></i> <?= esc($phone ?? '') ?></a>
            <a href="<?= esc($mailhtml ?? '') ?>" class="ag-hide-sm"><i class="bi bi-envelope"></i> <?= esc($mail ?? '') ?></a>
            <a href="<?= site_url('tracking') ?>" class="ag-hide-sm"><i class="bi bi-crosshair"></i> Track</a>
            <?php if (!empty($facebookhtml) && $facebookhtml !== '#'): ?>
                <a href="<?= esc($facebookhtml) ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <?php endif; ?>
            <?php if (!empty($instagramhtml) && $instagramhtml !== '#'): ?>
                <a href="<?= esc($instagramhtml) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Navbar -->
<header class="ag-nav" id="agNav">
    <div class="container ag-nav-inner">
        <a href="<?= site_url('/') ?>" class="ag-logo" aria-label="<?= esc($company3 ?? '') ?> home">
            <picture class="ag-logo-img">
                <img src="<?= base_url('assets/img/logo/logo.png') ?>" width="160" height="160" alt="<?= esc($company3 ?? '') ?> logo" fetchpriority="high">
            </picture>
        </a>

        <nav class="ag-menu" id="agMenu" aria-label="Main menu">
            <div class="ag-menu-top">
                <span class="ag-hand">Where to?</span>
                <button type="button" class="ag-menu-x" aria-label="Close menu" data-ag-close><i class="bi bi-x-lg"></i></button>
            </div>
            <ul>
                <li><a href="<?= site_url('/') ?>" class="<?= $isActive($page === 'home') ?>">Home</a></li>
                <li><a href="<?= site_url('about') ?>" class="<?= $isActive($page === 'about') ?>">About</a></li>
                <li class="ag-drop-wrap">
                    <a href="<?= site_url('services') ?>" class="<?= $isActive(strpos($page, 'service') === 0) ?>" aria-haspopup="true">Services <i class="bi bi-chevron-down"></i></a>
                    <div class="ag-drop">
                        <p class="ag-drop-title">What are you moving?</p>
                        <ul>
                            <?php foreach ($navServices as $srv): ?>
                                <li>
                                    <a href="<?= site_url('services/' . $srv['slug']) ?>">
                                        <i class="bi <?= esc($srv['icon']) ?>"></i>
                                        <span><?= esc($srv['title']) ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </li>
                <li><a href="<?= site_url('city') ?>" class="<?= $isActive($page === 'city') ?>">Locations</a></li>
                <li><a href="<?= site_url('tracking') ?>" class="<?= $isActive($page === 'tracking') ?>">Tracking</a></li>
                <li><a href="<?= site_url('reviews') ?>" class="<?= $isActive($page === 'reviews') ?>">Reviews</a></li>
                <li><a href="<?= site_url('blog') ?>" class="<?= $isActive(strpos($page, 'blog') === 0) ?>">Blog</a></li>
                <li><a href="<?= site_url('photo-gallery') ?>" class="<?= $isActive(strpos($page, 'gallery') !== false) ?>">Gallery</a></li>
                <li><a href="<?= site_url('contact') ?>" class="<?= $isActive($page === 'contact') ?>">Contact</a></li>
            </ul>
            <a href="<?= esc($telLink) ?>" class="ag-menu-call"><i class="bi bi-telephone-fill"></i> <?= esc($phone ?? '') ?></a>
        </nav>

        <div class="ag-nav-cta">
            <button type="button" class="ag-btn ag-btn-red ag-btn-sm" data-bs-toggle="modal" data-bs-target="#qteModal">
                <span>Free Quote</span> <i class="bi bi-arrow-right"></i>
            </button>
            <button type="button" class="ag-burger" aria-label="Open menu" aria-controls="agMenu" data-ag-open>
                <span></span><span></span>
            </button>
        </div>
    </div>
</header>
<div class="ag-scrim" data-ag-close></div>
