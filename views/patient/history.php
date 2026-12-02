<?php
/**
 * Patient Medical History Timeline View
 */
$catColors = [
    'diagnosis'    => 'text-bg-primary',
    'lab'          => 'text-bg-info',
    'immunization' => 'text-bg-success',
    'allergy'      => 'text-bg-danger',
    'surgery'      => 'text-bg-warning',
    'vital'        => 'text-bg-secondary',
];
?>
<div class="cc-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h6 fw-bold mb-0">Medical History Timeline</h2>
            <div class="small text-muted">Filter your clinical events by category</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= e(url('/patient/history')) ?>"
               class="btn btn-sm <?= $category === '' ? 'btn-primary' : 'btn-outline-secondary' ?>">All</a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= e(url('/patient/history?category=' . urlencode($cat))) ?>"
                   class="btn btn-sm text-capitalize <?= $category === $cat ? 'btn-primary' : 'btn-outline-secondary' ?>">
                    <?= e($cat) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (!empty($entries)): ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($entries as $entry): ?>
                <div class="p-3 rounded-3 border bg-light bg-opacity-50 d-flex flex-column flex-sm-row justify-content-between gap-2">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge rounded-pill <?= e($catColors[$entry['category']] ?? 'text-bg-secondary') ?> text-capitalize">
                                <?= e($entry['category']) ?>
                            </span>
                            <h3 class="h6 fw-bold mb-0"><?= e($entry['title']) ?></h3>
                            <?php if ((int) $entry['is_sample'] === 1): ?>
                                <span class="badge text-bg-light border text-muted">Sample</span>
                            <?php endif; ?>
                        </div>
                        <p class="small text-muted mb-0"><?= e($entry['description']) ?></p>
                    </div>
                    <div class="small fw-semibold text-muted text-nowrap">
                        <i class="bi bi-calendar-event me-1"></i><?= e(date('M d, Y', strtotime($entry['event_date']))) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="cc-empty-state">
            <i class="bi bi-clock-history fs-2 d-block mb-2"></i>
            No medical history records found for this category.
        </div>
    <?php endif; ?>
</div>
