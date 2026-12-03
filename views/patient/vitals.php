<?php
/**
 * Patient Vitals View (Log Measurements + Historical Chart & Records)
 */
?>
<div class="row g-4">
    <!-- Log Vitals Form -->
    <div class="col-12 col-lg-4">
        <div class="cc-card p-4">
            <div class="cc-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-heart-pulse text-primary me-2"></i>Record New Vitals</h2>
                    <div class="small text-muted">Saved to MySQL &amp; medical history</div>
                </div>
            </div>

            <form method="POST" action="<?= e(url('/patient/vitals')) ?>" class="needs-validation" novalidate>
                <?= csrfField() ?>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="sysBp" class="form-label small fw-semibold">Systolic BP</label>
                        <div class="input-group input-group-sm">
                            <input type="number" class="form-control" id="sysBp" name="systolic_bp"
                                   min="60" max="260" value="<?= e(old('systolic_bp', '120')) ?>" required>
                            <span class="input-group-text">mmHg</span>
                            <div class="invalid-feedback">60–260 mmHg</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <label for="diaBp" class="form-label small fw-semibold">Diastolic BP</label>
                        <div class="input-group input-group-sm">
                            <input type="number" class="form-control" id="diaBp" name="diastolic_bp"
                                   min="40" max="160" value="<?= e(old('diastolic_bp', '80')) ?>" required>
                            <span class="input-group-text">mmHg</span>
                            <div class="invalid-feedback">40–160 mmHg</div>
                        </div>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="heartRate" class="form-label small fw-semibold">Heart Rate</label>
                        <div class="input-group input-group-sm">
                            <input type="number" class="form-control" id="heartRate" name="heart_rate"
                                   min="30" max="220" value="<?= e(old('heart_rate', '72')) ?>" required>
                            <span class="input-group-text">bpm</span>
                            <div class="invalid-feedback">30–220 bpm</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <label for="spo2" class="form-label small fw-semibold">SpO2</label>
                        <div class="input-group input-group-sm">
                            <input type="number" class="form-control" id="spo2" name="spo2"
                                   min="50" max="100" value="<?= e(old('spo2', '98')) ?>" required>
                            <span class="input-group-text">%</span>
                            <div class="invalid-feedback">50–100%</div>
                        </div>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="glucose" class="form-label small fw-semibold">Blood Glucose</label>
                        <div class="input-group input-group-sm">
                            <input type="number" step="0.1" class="form-control" id="glucose" name="blood_glucose"
                                   min="20" max="600" value="<?= e(old('blood_glucose', '95.0')) ?>" required>
                            <span class="input-group-text">mg/dL</span>
                            <div class="invalid-feedback">20–600 mg/dL</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <label for="weight" class="form-label small fw-semibold">Weight</label>
                        <div class="input-group input-group-sm">
                            <input type="number" step="0.1" class="form-control" id="weight" name="weight_kg"
                                   min="10" max="350" value="<?= e(old('weight_kg', '62.0')) ?>" required>
                            <span class="input-group-text">kg</span>
                            <div class="invalid-feedback">10–350 kg</div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-cc-primary btn-sm w-100 py-2" data-loading-text="Saving vitals...">
                    <i class="bi bi-plus-circle me-1"></i> Save Vitals Entry
                </button>
            </form>
        </div>
    </div>

    <!-- Chart + Historical Table -->
    <div class="col-12 col-lg-8 d-flex flex-column gap-4">
        <?php if (!empty($chartVitals)): ?>
        <div class="cc-card p-4">
            <div class="cc-card-header">
                <div>
                    <h3 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-graph-up text-primary me-2"></i>Vitals History Chart</h3>
                    <div class="small text-muted">Blood pressure and heart rate trajectory</div>
                </div>
            </div>
            <div style="height: 220px;">
                <canvas id="vitalsHistoryChart"></canvas>
            </div>
        </div>
        <?php endif; ?>

        <div class="cc-card p-4">
            <div class="cc-card-header">
                <div>
                    <h3 class="h6 fw-bold mb-0 cc-heading">Recorded Measurements</h3>
                    <div class="small text-muted"><?= e((string) count($vitals)) ?> entry/entries on record</div>
                </div>
            </div>

            <?php if (!empty($vitals)): ?>
                <div class="table-responsive">
                    <table class="table cc-table align-middle small mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Blood Pressure</th>
                                <th>Heart Rate</th>
                                <th>Glucose</th>
                                <th>Weight</th>
                                <th>SpO2</th>
                                <th>Origin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($vitals as $v): ?>
                                <tr>
                                    <td class="text-nowrap cc-tabular"><?= e(date('M d, Y H:i', strtotime($v['recorded_at']))) ?></td>
                                    <td class="fw-semibold cc-tabular"><?= e((string) $v['systolic_bp']) ?>/<?= e((string) $v['diastolic_bp']) ?> mmHg</td>
                                    <td class="cc-tabular"><?= e((string) $v['heart_rate']) ?> bpm</td>
                                    <td class="cc-tabular"><?= e((string) $v['blood_glucose']) ?> mg/dL</td>
                                    <td class="cc-tabular"><?= e((string) $v['weight_kg']) ?> kg</td>
                                    <td><span class="cc-badge cc-badge-success cc-tabular"><?= e((string) $v['spo2']) ?>%</span></td>
                                    <td>
                                        <?php if ((int) $v['is_sample'] === 1): ?>
                                            <span class="cc-badge cc-badge-secondary">Sample</span>
                                        <?php else: ?>
                                            <span class="cc-badge cc-badge-primary">Logged</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="cc-empty-state">No vitals recorded yet.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if (!empty($chartVitals)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('vitalsHistoryChart');
    if (!ctx || typeof Chart === 'undefined') return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode(array_map(fn($v) => date('M d H:i', strtotime($v['recorded_at'])), $chartVitals)) ?>,
            datasets: [
                {
                    label: 'Systolic BP',
                    data: <?= json_encode(array_map(fn($v) => (int) $v['systolic_bp'], $chartVitals)) ?>,
                    borderColor: '#0B63CE',
                    borderWidth: 2.5,
                    tension: 0.35
                },
                {
                    label: 'Diastolic BP',
                    data: <?= json_encode(array_map(fn($v) => (int) $v['diastolic_bp'], $chartVitals)) ?>,
                    borderColor: '#60A5FA',
                    borderWidth: 2,
                    tension: 0.35
                },
                {
                    label: 'Heart Rate',
                    data: <?= json_encode(array_map(fn($v) => (int) $v['heart_rate'], $chartVitals)) ?>,
                    borderColor: '#0D9488',
                    borderWidth: 2.5,
                    tension: 0.35
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } },
            scales: {
                y: { grid: { color: '#F1F5F9' } },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>
<?php endif; ?>
