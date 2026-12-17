<section style="padding: 80px 0; text-align: center;">
    <div class="container">
        <p aria-hidden="true" style="margin: 0; color: var(--primary); font-size: clamp(5rem, 18vw, 8rem); font-weight: 800; line-height: 1;">404</p>
        <h1 style="margin: 20px 0 12px;">Page not found</h1>
        <p style="max-width: 520px; margin: 0 auto 28px; color: #5d6678; line-height: 1.7; overflow-wrap: anywhere;">
            <?php if (ENVIRONMENT !== 'production') : ?>
                <?= nl2br(esc($errorMessage ?? '')) ?>
            <?php else : ?>
                <?= esc(lang('Errors.sorryCannotFind')) ?>
            <?php endif; ?>
        </p>
        <a href="<?= site_url('/') ?>" class="btn btn-secondary">Go to homepage</a>
    </div>
</section>
