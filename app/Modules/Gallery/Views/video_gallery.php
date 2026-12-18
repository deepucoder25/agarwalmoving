<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Video gallery', null]],
    'heading' => 'Videos from <em>our moves</em>',
    'lead'    => 'Short clips of packing and loading, so you know what moving day looks like.',
]) ?>

<section class="ag-page">
    <div class="container">
        <?= view('Modules\Gallery\Views\gallery_nav', ['active' => 'video']) ?>

        <div class="ag-grid ag-grid-3">
            <?php if (!empty($videos)): ?>
                <?php foreach ($videos as $video): ?>
                    <figure class="ag-card ag-media">
                        <div class="ag-video">
                            <iframe src="<?= esc($video->video_url ?? '') ?>" title="<?= esc($video->title ?? 'Video') ?>" loading="lazy" allowfullscreen></iframe>
                        </div>
                        <?php if (!empty($video->title)): ?>
                            <figcaption class="ag-media-body"><b><?= esc($video->title) ?></b></figcaption>
                        <?php endif; ?>
                    </figure>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="ag-empty">
                    <i class="bi bi-camera-video-fill"></i>
                    <h2 class="ag-h3">No videos yet</h2>
                    <p>Videos will be added soon.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
