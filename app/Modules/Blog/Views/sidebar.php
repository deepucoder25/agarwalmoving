<?php
$telLink = 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? '');
$recent  = $recent_posts ?? [];
?>
<aside class="ag-aside">
    <?php if (!empty($recent)): ?>
        <div class="ag-panel ag-panel-flat">
            <h2 class="ag-h3">Recent posts</h2>
            <ul class="ag-postlist">
                <?php foreach ($recent as $p):
                    $pSlug = !empty($p->slug) ? $p->slug : $p->b_id;
                    $pDate = !empty($p->date) ? $p->date : (!empty($p->timestamp) ? date('M d, Y', strtotime($p->timestamp)) : '');
                ?>
                    <li>
                        <a href="<?= site_url('blog/' . $pSlug) ?>"><?= esc($p->title ?? '') ?></a>
                        <?php if ($pDate !== ''): ?><small><?= esc($pDate) ?></small><?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="ag-cta-card">
        <h2 class="ag-h3">Planning a move?</h2>
        <p>Call us with your dates and a rough list of items. We will set up a free survey and send a written price.</p>
        <?php if (!empty($phone)): ?>
            <a href="<?= esc($telLink) ?>" class="ag-btn ag-btn-gold"><i class="bi bi-telephone-fill"></i> <span><?= esc($phone) ?></span></a>
        <?php endif; ?>
        <a href="<?= site_url('contact') ?>" class="ag-btn ag-btn-ghost"><span>Send an enquiry</span></a>
    </div>
</aside>
