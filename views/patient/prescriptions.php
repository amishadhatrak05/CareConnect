<?php
/**
 * Patient Prescriptions View
 */
$rxBadge = [
    'active'       => 'cc-badge-success',
    'completed'    => 'cc-badge-secondary',
    'discontinued' => 'cc-badge-danger',
];
?>
<div class="cc-card p-4">
    <div class="cc-card-header">
        <div>
            <h2 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-capsule text-primary me-2"></i>Prescriptions</h2>
            <div class="small text-muted">Medications, dosages, prescribing doctor, and remaining refills</div>
        </div>
        <span class="cc-badge cc-badge-primary cc-tabular"><?= e((string) count($prescriptions)) ?> total</span>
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
                                <div class="d-flex align-items-center gap-2">
                                    <span class="cc-avatar-sm"><i class="bi bi-capsule"></i></span>
                                    <div>
                                        <div><?= e($rx['medicine_name']) ?></div>
                                        <?php if ((int) $rx['is_sample'] === 1): ?>
                                            <span class="cc-badge cc-badge-secondary" style="padding: 0.1rem 0.45rem;">Sample</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-medium"><?= e($rx['dosage']) ?></td>
                            <td><?= e($rx['frequency']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= e($rx['doctor_name']) ?></div>
                                <div class="text-muted"><?= e($rx['doctor_specialty']) ?></div>
                            </td>
                            <td><span class="cc-badge cc-badge-teal cc-tabular"><?= e((string) $rx['refills_remaining']) ?> left</span></td>
                            <td class="text-nowrap cc-tabular"><?= e(date('M d, Y', strtotime($rx['prescribed_date']))) ?></td>
                            <td>
                                <span class="cc-badge <?= e($rxBadge[$rx['status']] ?? 'cc-badge-secondary') ?> text-capitalize">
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
