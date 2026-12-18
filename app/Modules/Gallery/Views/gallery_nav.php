<?php $active = $active ?? 'photo'; ?>
<ul class="ag-chips ag-gallery-tabs">
    <li><a href="<?= site_url('photo-gallery') ?>" class="ag-chip<?= $active === 'photo' ? ' is-active' : '' ?>"<?= $active === 'photo' ? ' aria-current="page"' : '' ?>><i class="bi bi-camera-fill"></i> Photos</a></li>
    <li><a href="<?= site_url('video-gallery') ?>" class="ag-chip<?= $active === 'video' ? ' is-active' : '' ?>"<?= $active === 'video' ? ' aria-current="page"' : '' ?>><i class="bi bi-play-circle-fill"></i> Videos</a></li>
</ul>
