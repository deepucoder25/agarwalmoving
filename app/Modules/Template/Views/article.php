<?php
/**
 * Long-form page body (services, about, guides).
 *
 * $body     article HTML. Every <h2 id="..."> becomes an entry in "On this page".
 * $faqs     optional list of [question, answer] (plain text). Rendered as an accordion
 *           and as FAQPage structured data.
 * $faqTitle optional heading for the FAQ block.
 * $sidenav  optional list of [label, url, icon, isActive] for the sidebar.
 * $sideTitle optional heading for that list.
 * $updated  optional "Updated" label, e.g. "December 2026".
 * $top      optional HTML shown above the meta line (e.g. a cover image).
 * $published, $author optional meta for blog posts.
 */
$faqs     = $faqs ?? [];
$sidenav  = $sidenav ?? [];
$telLink  = 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? '');

// Table of contents from the article's own headings
preg_match_all('~<h2 id="([a-z0-9-]+)"[^>]*>(.*?)</h2>~s', $body ?? '', $m, PREG_SET_ORDER);
$toc = array_map(fn ($h) => [$h[1], trim(strip_tags($h[2]))], $m);
if ($faqs) {
    $toc[] = ['faq', 'Questions'];
}

$words   = str_word_count(strip_tags(($body ?? '') . ' ' . implode(' ', array_merge(...array_values($faqs ?: [[]])))));
$minutes = max(1, (int) round($words / 220));
?>
<section class="ag-page ag-article-page">
    <div class="container ag-layout">
        <article class="ag-article">
            <?= $top ?? '' ?>
            <p class="ag-meta">
                <?php if (!empty($published)): ?><span><i class="fa-regular fa-calendar"></i><?= esc($published) ?></span><?php endif; ?>
                <?php if (!empty($author)): ?><span><i class="fa-regular fa-user"></i><?= esc($author) ?></span><?php endif; ?>
                <?php if (!empty($updated)): ?><span><i class="fa-regular fa-calendar"></i>Updated <?= esc($updated) ?></span><?php endif; ?>
                <span><i class="fa-regular fa-clock"></i><?= $minutes ?> min read</span>
            </p>

            <?php if (count($toc) > 2): ?>
                <nav class="ag-toc" aria-labelledby="toc-title">
                    <h2 class="ag-toc-title" id="toc-title">On this page</h2>
                    <ol>
                        <?php foreach ($toc as [$id, $label]): ?>
                            <li><a href="#<?= esc($id) ?>"><?= esc($label) ?></a></li>
                        <?php endforeach; ?>
                    </ol>
                </nav>
            <?php endif; ?>

            <div class="ag-prose ag-article-body">
                <?= $body ?? '' ?>
            </div>

            <?php if ($faqs): ?>
                <section class="ag-article-faq" id="faq" aria-labelledby="faq-title">
                    <h2 class="ag-h2" id="faq-title"><?= esc($faqTitle ?? 'Questions people ask') ?></h2>
                    <div class="ag-faq">
                        <?php foreach ($faqs as $i => [$q, $a]): ?>
                            <details<?= $i === 0 ? ' open' : '' ?>>
                                <summary><?= esc($q) ?></summary>
                                <div><p><?= esc($a) ?></p></div>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </section>
                <script type="application/ld+json"><?= json_encode([
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    'mainEntity' => array_map(fn ($f) => [
                        '@type'          => 'Question',
                        'name'           => $f[0],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
                    ], $faqs),
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
            <?php endif; ?>

            <div class="ag-article-cta">
                <div>
                    <h2 class="ag-h3">Planning a move?</h2>
                    <p>Tell us what is moving and where. We do a free survey and send the price in writing.</p>
                </div>
                <div class="ag-article-cta-btns">
                    <button type="button" class="ag-btn ag-btn-red" data-bs-toggle="modal" data-bs-target="#qteModal"><span>Get a free quote</span> <i class="fa-solid fa-arrow-right"></i></button>
                    <a href="<?= esc($telLink) ?>" class="ag-btn ag-btn-ghost"><i class="fa-solid fa-phone"></i> <span><?= esc($phone ?? '') ?></span></a>
                </div>
            </div>
        </article>

        <aside class="ag-aside">
            <div class="ag-cta-card">
                <h2 class="ag-h3">Get a price in writing</h2>
                <p>Free survey at your place or on a video call. The quote includes packing material and labour.</p>
                <button type="button" class="ag-btn ag-btn-gold" data-bs-toggle="modal" data-bs-target="#qteModal"><span>Get a free quote</span> <i class="fa-solid fa-arrow-right"></i></button>
                <a href="<?= esc($telLink) ?>" class="ag-btn ag-btn-ghost"><i class="fa-solid fa-phone"></i> <span>Call <?= esc($phone ?? '') ?></span></a>
                <a href="<?= esc($whatsapphtml ?? '#') ?>" target="_blank" rel="noopener" class="ag-btn ag-btn-wa"><i class="fa-brands fa-whatsapp"></i> <span>WhatsApp photos</span></a>
            </div>

            <?php if ($sidenav): ?>
                <nav class="ag-panel ag-panel-flat" aria-label="<?= esc($sideTitle ?? 'Related pages') ?>">
                    <h2 class="ag-h3"><?= esc($sideTitle ?? 'Related pages') ?></h2>
                    <ul class="ag-sidenav">
                        <?php foreach ($sidenav as [$label, $url, $icon, $active]): ?>
                            <li><a href="<?= esc($url) ?>"<?= $active ? ' class="is-active" aria-current="page"' : '' ?>><i class="fa-solid <?= esc($icon) ?>"></i> <?= esc($label) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </aside>
    </div>
</section>
