<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Reviews', null]],
    'heading' => 'What customers <em>say about us</em>',
    'lead'    => 'Reviews written by people we have moved. We publish them as they come in, including the ones with fewer stars.',
]) ?>

<section class="ag-page" id="reviewsContainer">
    <div class="container">
        <div class="ag-head-row">
            <div>
                <h2 class="ag-h2">Customer reviews</h2>
                <p class="ag-muted">Filter by rating, or add your own after your move.</p>
            </div>
            <button type="button" class="ag-btn ag-btn-red" data-bs-toggle="modal" data-bs-target="#reviewModal"><span>Write a review</span> <i class="fa-solid fa-pen"></i></button>
        </div>

        <ul class="ag-chips ag-review-filter">
            <li><a href="<?= site_url('reviews') ?>" class="ag-chip<?= empty($star_filter) ? ' is-active' : '' ?>">All reviews</a></li>
            <?php for ($s = 5; $s >= 1; $s--): ?>
                <li><a href="<?= site_url('reviews') . '?star=' . $s ?>" class="ag-chip<?= ($star_filter === $s) ? ' is-active' : '' ?>"><?= $s ?> <i class="fa-solid fa-star" aria-hidden="true"></i><span class="visually-hidden"> stars</span></a></li>
            <?php endfor; ?>
        </ul>

        <div id="pageSuccessAlert" class="ag-alert ag-alert-ok is-hidden" role="status">
            <i class="fa-solid fa-circle-check"></i><span id="pageSuccessText"></span>
            <button type="button" class="ag-alert-close" data-hide="pageSuccessAlert" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <?php foreach (['success' => ['ok', 'fa-circle-check'], 'error' => ['err', 'fa-triangle-exclamation']] as $key => [$tone, $icon]): ?>
            <?php if (session()->getFlashdata($key)): ?>
                <div class="ag-alert ag-alert-<?= $tone ?>" role="status" id="flash-<?= $key ?>">
                    <i class="fa-solid <?= $icon ?>"></i><span><?= esc(session()->getFlashdata($key)) ?></span>
                    <button type="button" class="ag-alert-close" data-hide="flash-<?= $key ?>" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <div class="ag-grid ag-grid-3" id="reviewsList">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $r):
                    $starsCount = (int) ($r->stars ?? 5);
                    $pDate = !empty($r->posted_date) ? date('M d, Y', strtotime($r->posted_date)) : '';

                    $maskedEmail = '';
                    if (!empty($r->email)) {
                        $parts = explode('@', $r->email);
                        $userPart = $parts[0];
                        $domainPart = $parts[1] ?? '';
                        $len = strlen($userPart);
                        $maskedEmail = ($len > 3)
                            ? substr($userPart, 0, 2) . str_repeat('*', $len - 3) . substr($userPart, -1) . '@' . $domainPart
                            : '***@' . $domainPart;
                    }

                    $photos = !empty($r->r_img) ? array_filter(array_map('trim', explode(',', $r->r_img))) : [];
                ?>
                    <article class="ag-card ag-rcard" data-stars="<?= $starsCount ?>" itemprop="review" itemscope itemtype="https://schema.org/Review">
                        <meta itemprop="name" content="<?= esc($r->r_title ?: 'Customer review') ?>">
                        <div itemprop="itemReviewed" itemscope itemtype="https://schema.org/LocalBusiness">
                            <meta itemprop="name" content="<?= esc($company3 ?? '') ?>">
                        </div>

                        <div class="ag-rcard-top">
                            <span class="ag-stars" role="img" aria-label="<?= $starsCount ?> out of 5 stars" itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">
                                <meta itemprop="ratingValue" content="<?= $starsCount ?>">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fa-<?= ($i <= $starsCount) ? 'solid' : 'regular' ?> fa-star"></i>
                                <?php endfor; ?>
                            </span>
                            <small class="ag-muted"><?= esc($pDate) ?></small>
                        </div>

                        <?php if (!empty($r->r_title) || !empty($r->city)): ?>
                            <h3 class="ag-rcard-place"><i class="fa-solid fa-location-dot"></i><?= esc($r->city ?: $r->r_title) ?></h3>
                        <?php endif; ?>

                        <p class="ag-rcard-text" itemprop="reviewBody"><?= nl2br(esc($r->r_desc ?? '')) ?></p>

                        <?php if (!empty($photos)): ?>
                            <div class="ag-rcard-photos">
                                <?php foreach ($photos as $ph): ?>
                                    <img src="<?= base_url($ph) ?>" alt="Photo shared by <?= esc($r->name ?? 'customer') ?>" loading="lazy">
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="ag-rcard-who">
                            <span class="ag-avatar" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($r->name ?? 'C', 0, 1))) ?></span>
                            <div>
                                <b itemprop="author" itemscope itemtype="https://schema.org/Person"><span itemprop="name"><?= esc($r->name ?? 'Customer') ?></span></b>
                                <small><?= esc($maskedEmail) ?></small>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="ag-empty" id="initialEmptyAlert">
                    <i class="fa-regular fa-star"></i>
                    <h2 class="ag-h3"><?= empty($star_filter) ? 'No reviews yet' : 'No reviews with this rating' ?></h2>
                    <p>If we have moved you, tell others how it went.</p>
                    <button type="button" class="ag-btn ag-btn-red" data-bs-toggle="modal" data-bs-target="#reviewModal"><span>Write a review</span></button>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($total_rows > $per_page):
            $totalPages = (int) ceil($total_rows / $per_page);
            $filterQuery = !empty($star_filter) ? ('&star=' . $star_filter) : '';
        ?>
            <nav aria-label="Review pages">
                <ul class="ag-pager" id="reviewsPagination">
                    <?php for ($i = 0; $i < $totalPages; $i++):
                        $currOffset = $i * $per_page;
                        $isActive = ($currOffset == $offset);
                    ?>
                        <li><a href="<?= site_url('reviews?per_page=' . $currOffset . $filterQuery) ?>"<?= $isActive ? ' class="is-active" aria-current="page"' : '' ?>><?= $i + 1 ?></a></li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</section>

<?= view('Modules\Reviews\Views\reviewmodal') ?>
