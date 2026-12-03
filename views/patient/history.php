<?php
/**
 * Patient Medical History Timeline View
 */
$catColors = [
    'diagnosis'    => 'cc-badge-primary',
    'lab'          => 'cc-badge-teal',
    'immunization' => 'cc-badge-success',
    'allergy'      => 'cc-badge-danger',
    'surgery'      => 'cc-badge-warning',
    'vital'        => 'cc-badge-secondary',
];
?>
<div class="cc-card p-4">
    <div class="cc-card-header">
        <div>
            <h2 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-clock-history text-primary me-2"></i>Medical History Timeline</h2>
            <div class="small text-muted">Filter your clinical events by category</div>
        </div>
        <div class="cc-filter-pills">
            <a href="<?= e(url('/patient/history')) ?>"
               class="cc-filter-pill <?= $category === '' ? 'active' : '' ?>">All</a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= e(url('/patient/history?category=' . urlencode($cat))) ?>"
                   class="cc-filter-pill text-capitalize <?= $category === $cat ? 'active' : '' ?>">
                    <?= e($cat) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (!empty($entries)): ?>
        <div class="cc-timeline">
            <?php foreach ($entries as $entry): ?>
                <div class="cc-timeline-item">
                    <span class="cc-timeline-dot"></span>
                    <div class="p-3 rounded-3 border bg-light bg-opacity-60 d-flex flex-column flex-sm-row justify-content-between gap-2">
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="cc-badge <?= e($catColors[$entry['category']] ?? 'cc-badge-secondary') ?> text-capitalize">
                                    <?= e($entry['category']) ?>
                                </span>
                                <h3 class="h6 fw-bold mb-0 cc-heading"><?= e($entry['title']) ?></h3>
                                <?php if ((int) $entry['is_sample'] === 1): ?>
                                    <span class="cc-badge cc-badge-secondary">Sample</span>
                                <?php endif; ?>
                            </div>
                            <p class="small text-muted mb-0"><?= e($entry['description']) ?></p>
                        </div>
                        <div class="small fw-semibold text-muted text-nowrap cc-tabular">
                            <i class="bi bi-calendar-event me-1"></i><?= e(date('M d, Y', strtotime($entry['event_date']))) ?>
                        </div>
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
