<?php
$r = $review;
$starsCount = (int) ($r->stars ?? 5);
$pDate = !empty($r->posted_date) ? date('M d, Y', strtotime($r->posted_date)) : '';
$photos = !empty($r->r_img) ? array_filter(array_map('trim', explode(',', $r->r_img))) : [];
?>
<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Reviews', site_url('reviews')], ['Review', null]],
    'heading' => 'Review by <em>' . esc($r->name ?? 'a customer') . '</em>',
    'lead'    => $pDate !== '' ? 'Posted on ' . $pDate : '',
]) ?>

<section class="ag-page">
    <div class="container ag-narrow">
        <article class="ag-panel">
            <div class="ag-rcard-top">
                <span class="ag-stars" role="img" aria-label="<?= $starsCount ?> out of 5 stars">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa-<?= ($i <= $starsCount) ? 'solid' : 'regular' ?> fa-star"></i>
                    <?php endfor; ?>
                </span>
                <small class="ag-muted"><?= esc($pDate) ?></small>
            </div>

            <?php if (!empty($r->r_title) || !empty($r->city)): ?>
                <h2 class="ag-rcard-place"><i class="fa-solid fa-location-dot"></i><?= esc($r->city ?: $r->r_title) ?></h2>
            <?php endif; ?>

            <p class="ag-quote-lg"><?= nl2br(esc($r->r_desc ?? '')) ?></p>

            <?php if (!empty($photos)): ?>
                <div class="ag-rcard-photos ag-rcard-photos-lg">
                    <?php foreach ($photos as $ph): ?>
                        <img src="<?= base_url($ph) ?>" alt="Photo shared by <?= esc($r->name ?? 'customer') ?>" loading="lazy">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="ag-rcard-who ag-rcard-who-split">
                <span class="ag-avatar ag-avatar-lg" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($r->name ?? 'C', 0, 1))) ?></span>
                <div>
                    <b><?= esc($r->name ?? 'Customer') ?></b>
                    <small>Customer</small>
                </div>
                <a href="<?= site_url('reviews') ?>" class="ag-btn ag-btn-ghost"><i class="fa-solid fa-arrow-left"></i> <span>All reviews</span></a>
            </div>
        </article>
    </div>
</section>
