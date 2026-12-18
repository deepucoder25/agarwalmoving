<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Blog', null]],
    'heading' => 'Moving <em>notes</em>',
    'lead'    => 'Packing advice, checklists and what to expect when you move house, office or vehicle.',
]) ?>

<section class="ag-page">
    <div class="container ag-layout">
        <div>
            <?php if (!empty($blogs)): ?>
                <div class="ag-grid ag-grid-2">
                    <?php foreach ($blogs as $i => $b):
                        $link    = site_url('blog/' . (!empty($b->slug) ? $b->slug : $b->b_id));
                        $dateStr = !empty($b->date) ? $b->date : (!empty($b->timestamp) ? date('M d, Y', strtotime($b->timestamp)) : '');
                    ?>
                        <article class="ag-card ag-media">
                            <?php if (!empty($b->image)): ?>
                                <a href="<?= $link ?>" class="ag-media-img" tabindex="-1" aria-hidden="true">
                                    <picture>
                                        <?php if ($sm = blog_image_sm_url($b->image)): ?><source media="(max-width: 575px)" srcset="<?= $sm ?>" width="600" height="315"><?php endif; ?>
                                        <img src="<?= blog_image_url($b->image) ?>" alt="<?= esc($b->title ?? '') ?>" width="1200" height="630" <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"' ?>>
                                    </picture>
                                </a>
                            <?php endif; ?>
                            <div class="ag-media-body">
                                <p class="ag-meta">
                                    <?php if ($dateStr !== ''): ?><span><i class="fa-regular fa-calendar"></i><?= esc($dateStr) ?></span><?php endif; ?>
                                    <?php if (!empty($b->author)): ?><span><i class="fa-regular fa-user"></i><?= esc($b->author) ?></span><?php endif; ?>
                                </p>
                                <h2 class="ag-h3"><a href="<?= $link ?>"><?= esc($b->title ?? '') ?></a></h2>
                                <p><?= esc(mb_strimwidth(trim(strip_tags($b->description ?? '')), 0, 120, '…')) ?></p>
                                <div class="ag-card-foot">
                                    <a href="<?= $link ?>" class="ag-textlink">Read article <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php if ($total > $per_page): ?>
                    <nav aria-label="Blog pages">
                        <ul class="ag-pager">
                            <?php for ($i = 0, $pages = (int) ceil($total / $per_page); $i < $pages; $i++):
                                $o = $i * $per_page;
                            ?>
                                <li><a href="<?= site_url('blog/view/' . $o) ?>" class="<?= $o == $offset ? 'is-active' : '' ?>"<?= $o == $offset ? ' aria-current="page"' : '' ?>><?= $i + 1 ?></a></li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="ag-empty">
                    <i class="fa-regular fa-newspaper"></i>
                    <h2 class="ag-h3">No articles yet</h2>
                    <p>We are writing the first few. Check back soon.</p>
                </div>
            <?php endif; ?>
        </div>

        <?= view('Modules\Blog\Views\sidebar', ['recent_posts' => $recent_posts ?? [], 'phone' => $phone ?? '']) ?>
    </div>
</section>
