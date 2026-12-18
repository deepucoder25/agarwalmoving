<?php if (!empty($reviews)): ?>
<section class="ag-sec ag-notes-sec">
    <div class="container">
        <div class="ag-split-head" data-reveal>
            <div>
                <span class="ag-eyebrow"><?= $eyebrow ?? '06 &mdash; Reviews' ?></span>
                <h2>Notes from people<br><em>we've moved.</em></h2>
            </div>
            <div class="ag-notes-ctrl">
                <a href="<?= site_url('reviews') ?>" class="ag-textlink">Read all reviews <i class="fa-solid fa-arrow-right"></i></a>
                <div class="ag-notes-nav">
                    <button type="button" aria-label="Previous review" data-notes-prev><i class="fa-solid fa-arrow-left"></i></button>
                    <button type="button" aria-label="Next review" data-notes-next><i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>
        </div>

    <div class="ag-notes-marquee" data-reveal data-notes>
        <div class="ag-notes-track">
            <?php for ($loop = 0; $loop < 2; $loop++): ?>
                <?php foreach ($reviews as $i => $r): ?>
                    <?php $stars = max(0, min(5, (int) ($r->stars ?? 0))); ?>
                    <article class="ag-note ag-note-<?= $i % 3 ?>"<?= $loop ? ' aria-hidden="true"' : '' ?>>
                        <span class="ag-note-tape" aria-hidden="true"></span>
                        <div class="ag-note-stars" role="img" aria-label="<?= $stars ?> out of 5 stars">
                            <?php for ($s = 1; $s <= 5; $s++): ?><i class="fa-<?= $s <= $stars ? 'solid' : 'regular' ?> fa-star"></i><?php endfor; ?>
                        </div>
                        <?php if (!empty($r->r_title)): ?><h3><?= esc($r->r_title) ?></h3><?php endif; ?>
                        <p>&ldquo;<?= esc(mb_strimwidth((string) ($r->r_desc ?? ''), 0, 180, '…')) ?>&rdquo;</p>
                        <footer>
                            <span class="ag-note-ini"><?= esc(mb_strtoupper(mb_substr((string) ($r->name ?? '?'), 0, 1))) ?></span>
                            <span><b><?= esc($r->name ?? '') ?></b><?php if (!empty($r->city)): ?><small><?= esc($r->city) ?></small><?php endif; ?></span>
                        </footer>
                    </article>
                <?php endforeach; ?>
            <?php endfor; ?>
        </div>
    </div>
    </div>
</section>
<?php endif; ?>
