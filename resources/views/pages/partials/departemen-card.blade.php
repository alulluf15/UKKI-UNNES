<?php
$images = array_values(array_filter($images ?? []));
$cardTitle = $title ?? '';
$cardHref = $href ?? '#';
$fallbackLabel = $shortName ?? $cardTitle;
?>

<article class="dept-card">
    <div class="dept-cover-wrap" data-cover-carousel role="group" aria-label="Sampul <?= htmlspecialchars($cardTitle) ?>">
        <?php if ($images !== []): ?>
            <a href="<?= htmlspecialchars($cardHref) ?>" class="dept-cover-link" aria-label="Lihat <?= htmlspecialchars($cardTitle) ?>">
                <?php foreach ($images as $index => $image): ?>
                    <img src="<?= htmlspecialchars($image) ?>"
                         alt="<?= htmlspecialchars($cardTitle) ?><?= count($images) > 1 ? ' - Sampul ' . ($index + 1) : '' ?>"
                         class="dept-cover-img"
                         data-carousel-slide
                         <?= $index === 0 ? '' : 'hidden' ?>
                         loading="lazy">
                <?php endforeach; ?>
            </a>
            <?php if (count($images) > 1): ?>
                <div class="dept-carousel-controls" role="group" aria-label="Navigasi sampul">
                    <button type="button" class="dept-carousel-button" data-slide-change="-1" aria-label="Sampul sebelumnya">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
                    </button>
                    <span class="dept-carousel-status" data-slide-status aria-live="polite" aria-atomic="true">1 dari <?= count($images) ?></span>
                    <button type="button" class="dept-carousel-button" data-slide-change="1" aria-label="Sampul berikutnya">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>
                    </button>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="dept-cover-fallback">
                <div class="dept-fallback-icon" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <span class="dept-fallback-badge"><?= htmlspecialchars($fallbackLabel) ?></span>
            </div>
        <?php endif; ?>
    </div>
    <a href="<?= htmlspecialchars($cardHref) ?>" class="dept-card-body">
        <h3 class="dept-card-title"><?= htmlspecialchars($cardTitle) ?></h3>
    </a>
</article>
