<div class="modal fade ag-modal" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="ag-modal-head">
                <div>
                    <h2 id="reviewModalLabel">Write a review</h2>
                    <p>Tell us how your move went. Your email is not shown in full.</p>
                </div>
                <button type="button" class="ag-modal-x" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="ag-modal-body">
                <form id="reviewForm" class="ag-form ag-review-form" data-url="<?= site_url('reviews/submit') ?>" data-result="reviewModalResult" enctype="multipart/form-data" novalidate>
                    <?= csrf_field() ?>
                    <fieldset class="ag-rating-row">
                        <legend class="visually-hidden">Your rating</legend>
                        <small aria-hidden="true">Your rating</small>
                        <div class="ag-star-pick">
                            <?php for ($s = 5; $s >= 1; $s--): ?>
                                <input type="radio" name="rating" value="<?= $s ?>" id="star<?= $s ?>"<?= $s === 5 ? ' checked' : '' ?>>
                                <label for="star<?= $s ?>" title="<?= $s ?> star<?= $s > 1 ? 's' : '' ?>"><i class="fa-solid fa-star" aria-hidden="true"></i><span class="visually-hidden"><?= $s ?> star<?= $s > 1 ? 's' : '' ?></span></label>
                            <?php endfor; ?>
                        </div>
                    </fieldset>

                    <div class="ag-form-row">
                        <div class="ag-field ag-field-ico"><i class="fa-solid fa-user"></i><input type="text" name="name" class="ag-input" required placeholder="Your name" autocomplete="name"></div>
                        <div class="ag-field ag-field-ico"><i class="fa-solid fa-envelope"></i><input type="email" name="email" class="ag-input" required placeholder="Email address" autocomplete="email"></div>
                    </div>
                    <div class="ag-field ag-field-ico"><i class="fa-solid fa-location-dot"></i><input type="text" name="city" class="ag-input" placeholder="City you moved from or to"></div>
                    <div class="ag-field ag-field-ico"><i class="fa-solid fa-comment-dots"></i><textarea name="review" class="ag-input" rows="4" required placeholder="How did the move go?"></textarea></div>
                    <div class="ag-field">
                        <label for="reviewPhotos" class="ag-file-label">Photos (optional)</label>
                        <input type="file" id="reviewPhotos" name="review_images[]" class="ag-input ag-input-file" multiple accept="image/jpeg,image/png,image/webp,image/gif">
                        <p class="ag-form-note">Up to 5 photos, 2 MB each. JPG, PNG, WEBP or GIF.</p>
                    </div>

                    <div id="reviewModalResult" class="ag-form-result" aria-live="polite"></div>
                    <button type="submit" class="ag-btn ag-btn-red"><span>Submit review</span> <i class="fa-solid fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>
