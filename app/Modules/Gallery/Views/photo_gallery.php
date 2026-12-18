<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Photo gallery', null]],
    'heading' => 'Photos from <em>our moves</em>',
    'lead'    => 'Packing, loading and delivery on real jobs.',
]) ?>

<section class="ag-page">
    <div class="container">
        <?= view('Modules\Gallery\Views\gallery_nav', ['active' => 'photo']) ?>

        <div class="ag-grid ag-grid-3">
            <?php if (!empty($photos)): ?>
                <?php foreach ($photos as $photo): ?>
                    <figure class="ag-card ag-media">
                        <span class="ag-media-img">
                            <img src="<?= base_url('assets/uploads/gallery/' . ($photo->image ?? '')) ?>" alt="<?= esc($photo->title ?? 'Moving photo') ?>" loading="lazy" data-fallback="<?= base_url('assets/img/placeholder.svg') ?>">
                        </span>
                        <?php if (!empty($photo->title) || !empty($photo->album_name)): ?>
                            <figcaption class="ag-media-body">
                                <?php if (!empty($photo->album_name)): ?><span class="ag-tag-pill"><?= esc($photo->album_name) ?></span><?php endif; ?>
                                <?php if (!empty($photo->title)): ?><b><?= esc($photo->title) ?></b><?php endif; ?>
                            </figcaption>
                        <?php endif; ?>
                    </figure>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="ag-empty">
                    <i class="fa-regular fa-images"></i>
                    <h2 class="ag-h3">No photos yet</h2>
                    <p>Photos will be added soon.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
