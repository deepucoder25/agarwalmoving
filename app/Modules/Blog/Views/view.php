<?php
$post    = $query[0] ?? null;
$dateStr = !empty($post->date) ? $post->date : (!empty($post->timestamp) ? date('M d, Y', strtotime($post->timestamp)) : '');
$body    = $post->description ?? '';
if ($body === strip_tags($body)) {
    // Plain text keeps its line breaks
    $body = '<p>' . nl2br(esc($body)) . '</p>';
} else {
    // Admin editor (Summernote) HTML: drop its inline styling so the post takes the site's design,
    // keep a single page <h1> (the hero), and give every <h2> an id for "On this page".
    $body = preg_replace('~\s(style|class|face|color|size)="[^"]*"~i', '', $body);
    $body = preg_replace('~</?font\b[^>]*>~i', '', $body);
    $body = preg_replace('~<(/?)h1\b~i', '<$1h2', $body);
    $usedIds = [];
    $body = preg_replace_callback('~<h2\b([^>]*)>(.*?)</h2>~is', function ($m) use (&$usedIds) {
        $attrs = preg_replace('~\sid="[^"]*"~i', '', $m[1]);
        $id    = preg_match('~\sid="([a-z0-9-]+)"~', $m[1], $idm) ? $idm[1]
               : (trim(preg_replace('~[^a-z0-9]+~', '-', strtolower(html_entity_decode(strip_tags($m[2])))), '-') ?: 'section');
        $base = $id;
        for ($n = 2; isset($usedIds[$id]); $n++) {
            $id = $base . '-' . $n;
        }
        $usedIds[$id] = true;
        return '<h2 id="' . $id . '"' . $attrs . '>' . $m[2] . '</h2>';
    }, $body);
    // Tables from the editor scroll on small screens like the rest of the site
    $body = preg_replace('~<table\b(?![^>]*ag-skip)~i', '<div class="ag-table-wrap"><table', $body);
    $body = preg_replace('~</table>~i', '</table></div>', $body);
}
$imgUrl  = !empty($post->image) ? blog_image_url($post->image) : '';

$top = $imgUrl !== ''
    ? '<figure class="ag-feature-img"><picture>'
      . (($sm = blog_image_sm_url($post->image)) ? '<source media="(max-width: 575px)" srcset="' . esc($sm) . '" width="600" height="315">' : '')
      . '<img src="' . esc($imgUrl) . '" alt="' . esc($post->title ?? '') . '" width="1200" height="630" fetchpriority="high"></picture></figure>'
    : '';

$sidenav = [];
foreach ($recent_posts ?? [] as $p) {
    $sidenav[] = [$p->title ?? '', site_url('blog/' . (!empty($p->slug) ? $p->slug : $p->b_id)), 'bi-newspaper', false];
}
$sidenav[] = ['All articles', site_url('blog'), 'bi-arrow-left', false];
?>
<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Blog', site_url('blog')], [$post->title ?? 'Article', null]],
    'heading' => esc($post->title ?? 'Article'),
    'lead'    => $post->meta_desc ?? '',
]) ?>

<?= view('Modules\Template\Views\article', [
    'top'          => $top,
    'body'         => $body,
    'published'    => $dateStr,
    'author'       => $post->author ?? '',
    'sidenav'      => $sidenav,
    'sideTitle'    => 'More articles',
    'phone'        => $phone ?? '',
    'whatsapphtml' => $whatsapphtml ?? '',
]) ?>

<script type="application/ld+json"><?= json_encode(array_filter([
    '@context'      => 'https://schema.org',
    '@type'         => 'BlogPosting',
    'headline'      => $post->title ?? '',
    'description'   => $post->meta_desc ?: mb_substr(trim(strip_tags($body)), 0, 160),
    'image'         => $imgUrl ?: null,
    'datePublished' => !empty($post->timestamp) ? date('c', strtotime($post->timestamp)) : null,
    'author'        => ['@type' => 'Organization', 'name' => $post->author ?: ($company3 ?? '')],
    'publisher'     => ['@type' => 'Organization', 'name' => $company3 ?? '', 'logo' => ['@type' => 'ImageObject', 'url' => base_url('assets/img/logo/logo.png')]],
    'mainEntityOfPage' => current_url(),
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
