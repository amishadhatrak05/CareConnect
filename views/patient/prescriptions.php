<?php
/**
 * Patient Prescriptions View
 */
$rxBadge = [
    'active'       => 'text-bg-success',
    'completed'    => 'text-bg-secondary',
    'discontinued' => 'text-bg-danger',
];
?>
<div class="cc-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h6 fw-bold mb-0">Prescriptions</h2>
            <div class="small text-muted">Medications, dosages, prescribing doctor, and remaining refills</div>
        </div>
    </div>

    <?php if (!empty($prescriptions)): ?>
        <div class="table-responsive">
            <table class="table cc-table align-middle small mb-0">
                <thead>
                    <tr>
                        <th>Medicine</th>
                        <th>Dosage</th>
                        <th>Frequency</th>
                        <th>Prescribed By</th>
                        <th>Refills</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prescriptions as $rx): ?>
                        <tr>
                            <td class="fw-semibold">
                                <i class="bi bi-capsule text-primary me-1"></i><?= e($rx['medicine_name']) ?>
                                <?php if ((int) $rx['is_sample'] === 1): ?>
                                    <span class="badge text-bg-light border text-muted ms-1">Sample</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($rx['dosage']) ?></td>
                            <td><?= e($rx['frequency']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= e($rx['doctor_name']) ?></div>
                                <div class="text-muted"><?= e($rx['doctor_specialty']) ?></div>
                            </td>
                            <td><span class="badge text-bg-info bg-opacity-10 text-info fw-semibold"><?= e((string) $rx['refills_remaining']) ?> left</span></td>
                            <td class="text-nowrap"><?= e(date('M d, Y', strtotime($rx['prescribed_date']))) ?></td>
                            <td>
                                <span class="badge rounded-pill <?= e($rxBadge[$rx['status']] ?? 'text-bg-secondary') ?> text-capitalize">
                                    <?= e($rx['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="cc-empty-state">
            <i class="bi bi-capsule fs-2 d-block mb-2"></i>
            You do not have any prescriptions on file yet.
        </div>
    <?php endif; ?>
</div>
