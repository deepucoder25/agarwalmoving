<?php
/**
 * Responsive photo from public/assets/img/moves/.
 * Each photo has two files: {name}.webp (desktop, under 100 KB) and {name}-sm.webp (mobile, under 50 KB).
 *
 * $name     file name without extension, e.g. "packed-refrigerator-loaded-in-truck"
 * $alt      what the photo shows (required)
 * $caption  optional caption under the photo
 * $class    optional extra class on the <figure>
 */
$base = 'assets/img/moves/' . $name;
$desk = FCPATH . $base . '.webp';
if (!is_file($desk)) {
    return;
}
[$w, $h] = getimagesize($desk);
[$sw, $sh] = is_file(FCPATH . $base . '-sm.webp') ? getimagesize(FCPATH . $base . '-sm.webp') : [$w, $h];
?>
<figure class="ag-photo<?= !empty($class) ? ' ' . esc($class) : '' ?>">
    <picture>
        <source media="(max-width: 575px)" srcset="<?= base_url($base . '-sm.webp') ?>" width="<?= $sw ?>" height="<?= $sh ?>">
        <img src="<?= base_url($base . '.webp') ?>" alt="<?= esc($alt) ?>" width="<?= $w ?>" height="<?= $h ?>" loading="lazy" decoding="async">
    </picture>
    <?php if (!empty($caption)): ?>
        <figcaption><?= esc($caption) ?></figcaption>
    <?php endif; ?>
</figure>
