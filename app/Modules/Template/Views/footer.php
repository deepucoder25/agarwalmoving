<?php
$telLink = 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? '');
$waLink  = $whatsapphtml ?? ('https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsapp ?? ''));
$footSrv = (new \Modules\Services\Models\ServiceModel())->getAll();
$socials = [
    'facebookhtml'  => 'fa-facebook-f',
    'instagramhtml' => 'fa-instagram',
    'twitterhtml'   => 'fa-x-twitter',
    'linkedinhtml'  => 'fa-linkedin-in',
    'youtubehtml'   => 'fa-youtube',
    'waLink'        => 'fa-whatsapp',
];
?>
<!-- Ticket CTA -->
<section class="ag-ticket-zone">
    <div class="container">
        <div class="ag-ticket" data-reveal>
            <div class="ag-ticket-main">
                <span class="ag-hand ag-ticket-note">no pressure, just a chat</span>
                <h2>Ready when you are.</h2>
                <p>Tell us where you're headed. We'll plan the rest: packing, paperwork, the truck and the timing.</p>
            </div>
            <div class="ag-ticket-stub">
                <a href="<?= esc($telLink) ?>" class="ag-ticket-phone"><i class="fa-solid fa-phone"></i> <?= esc($phone ?? '') ?></a>
                <button type="button" class="ag-btn ag-btn-gold" data-bs-toggle="modal" data-bs-target="#qteModal"><span>Get free quote</span> <i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>
    </div>
</section>

<footer class="ag-footer">
    <div class="container ag-footer-grid">
        <div class="ag-footer-about">
            <a href="<?= site_url('/') ?>" class="ag-logo ag-logo-light">
                <picture class="ag-logo-img">
                    <img src="<?= base_url('assets/img/logo/logo.png') ?>" width="160" height="160" alt="<?= esc($company3 ?? '') ?> logo" loading="lazy">
                </picture>
            </a>
            <p>Packing, moving and storage for homes and businesses, in India and abroad. On the road since <?= esc($startYear ?? '') ?>.</p>
            <div class="ag-socials">
                <?php foreach ($socials as $key => $icon): ?>
                    <?php $url = $$key ?? '#'; $isSet = !empty($url) && $url !== '#'; ?>
                    <a href="<?= esc($isSet ? $url : '#') ?>"<?= $isSet ? ' target="_blank" rel="noopener"' : '' ?> aria-label="<?= esc(ucfirst(str_replace('html', '', $key))) ?>"><i class="fa-brands <?= $icon ?>"></i></a>
                <?php endforeach; ?>
            </div>
        </div>

        <div>
            <h3>Company</h3>
            <ul class="ag-footer-list">
                <li><a href="<?= site_url('about') ?>">About us</a></li>
                <li><a href="<?= site_url('why-choose-us') ?>">Why choose us</a></li>
                <li><a href="<?= site_url('reviews') ?>">Reviews</a></li>
                <li><a href="<?= site_url('blog') ?>">Blog</a></li>
                <li><a href="<?= site_url('photo-gallery') ?>">Gallery</a></li>
                <li><a href="<?= site_url('faqs') ?>">FAQs</a></li>
                <li><a href="<?= site_url('contact') ?>">Contact</a></li>
            </ul>
        </div>

        <div>
            <h3>Services</h3>
            <ul class="ag-footer-list">
                <?php foreach ($footSrv as $srv): ?>
                    <li><a href="<?= site_url('services/' . $srv['slug']) ?>"><?= esc($srv['title']) ?></a></li>
                <?php endforeach; ?>
                <li><a href="<?= site_url('tracking') ?>">Track shipment</a></li>
            </ul>
        </div>

        <div>
            <h3>Visit / Call</h3>
            <address class="ag-footer-contact">
                <p><i class="fa-solid fa-location-dot"></i> <?= esc($address ?? '') ?></p>
                <p><i class="fa-solid fa-phone"></i> <a href="<?= esc($telLink) ?>"><?= esc($phone ?? '') ?></a></p>
                <p><i class="fa-regular fa-envelope"></i> <a href="<?= esc($mailhtml ?? '') ?>"><?= esc($mail ?? '') ?></a></p>
                <p><i class="fa-regular fa-clock"></i> <?= esc($workingHours ?? '') ?></p>
            </address>
        </div>
    </div>

    <div class="ag-wordmark" aria-hidden="true">AGARWAL MOVING</div>

    <div class="ag-footer-bottom">
        <div class="container ag-footer-bottom-inner">
            <span>&copy; <?= date('Y') ?> <?= esc($company3 ?? '') ?>. All rights reserved.</span>
            <span>
                <a href="<?= site_url('privacy-policy') ?>">Privacy</a>
                <a href="<?= site_url('terms-and-conditions') ?>">Terms</a>
                <a href="#top" class="ag-to-top" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></a>
            </span>
        </div>
    </div>
</footer>

<!-- Floating contact -->
<div class="ag-floaters ag-floaters-left">
    <a href="<?= esc($waLink) ?>" target="_blank" rel="noopener" class="ag-fl ag-fl-wa" aria-label="Chat on WhatsApp">
        <span class="ag-fl-tip">Chat on WhatsApp</span><i class="fa-brands fa-whatsapp"></i>
    </a>
</div>
<div class="ag-floaters">
    <button type="button" class="ag-fl ag-fl-quote" aria-label="Get Quote" data-bs-toggle="modal" data-bs-target="#qteModal">
        <span class="ag-fl-tip">Get free quote</span><i class="fa-solid fa-file-invoice" aria-hidden="true"></i>
    </button>
    <a href="<?= esc($telLink) ?>" class="ag-fl ag-fl-call" aria-label="Call us">
        <span class="ag-fl-tip">Call now</span><i class="fa-solid fa-phone"></i>
    </a>
</div>

<!-- Quote Modal Component (Callable site-wide) -->
<?= view('Modules\Contacts\Views\quotemodal') ?>

<!-- Bootstrap 5 JS Bundle CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/form.js') ?>"></script>

</body>
</html>
