<?php $active = $active ?? 'photo'; ?>
<ul class="ag-chips ag-gallery-tabs">
    <li><a href="<?= site_url('photo-gallery') ?>" class="ag-chip<?= $active === 'photo' ? ' is-active' : '' ?>"<?= $active === 'photo' ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-camera"></i> Photos</a></li>
    <li><a href="<?= site_url('video-gallery') ?>" class="ag-chip<?= $active === 'video' ? ' is-active' : '' ?>"<?= $active === 'video' ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-circle-play"></i> Videos</a></li>
</ul>
