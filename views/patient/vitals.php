<?php
/**
 * Patient Vitals View (Log Measurements + Historical Chart & Records)
 */
?>
<div class="row g-4">
    <!-- Log Vitals Form -->
    <div class="col-12 col-lg-4">
        <div class="cc-card p-4">
            <h2 class="h6 fw-bold mb-1"><i class="bi bi-heart-pulse text-primary me-2"></i>Record New Vitals</h2>
            <p class="small text-muted mb-3">Saved to MySQL and added to your medical history timeline.</p>

            <form method="POST" action="<?= e(url('/patient/vitals')) ?>" class="needs-validation" novalidate>
                <?= csrfField() ?>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="sysBp" class="form-label small fw-semibold">Systolic BP</label>
                        <input type="number" class="form-control form-control-sm" id="sysBp" name="systolic_bp"
                               min="60" max="260" value="<?= e(old('systolic_bp', '120')) ?>" required>
                        <div class="invalid-feedback">60–260 mmHg</div>
                    </div>
                    <div class="col-6">
                        <label for="diaBp" class="form-label small fw-semibold">Diastolic BP</label>
                        <input type="number" class="form-control form-control-sm" id="diaBp" name="diastolic_bp"
                               min="40" max="160" value="<?= e(old('diastolic_bp', '80')) ?>" required>
                        <div class="invalid-feedback">40–160 mmHg</div>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="heartRate" class="form-label small fw-semibold">Heart Rate (bpm)</label>
                        <input type="number" class="form-control form-control-sm" id="heartRate" name="heart_rate"
                               min="30" max="220" value="<?= e(old('heart_rate', '72')) ?>" required>
                        <div class="invalid-feedback">30–220 bpm</div>
                    </div>
                    <div class="col-6">
                        <label for="spo2" class="form-label small fw-semibold">SpO2 (%)</label>
                        <input type="number" class="form-control form-control-sm" id="spo2" name="spo2"
                               min="50" max="100" value="<?= e(old('spo2', '98')) ?>" required>
                        <div class="invalid-feedback">50–100%</div>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="glucose" class="form-label small fw-semibold">Blood Glucose (mg/dL)</label>
                        <input type="number" step="0.1" class="form-control form-control-sm" id="glucose" name="blood_glucose"
                               min="20" max="600" value="<?= e(old('blood_glucose', '95.0')) ?>" required>
                        <div class="invalid-feedback">20–600 mg/dL</div>
                    </div>
                    <div class="col-6">
                        <label for="weight" class="form-label small fw-semibold">Weight (kg)</label>
                        <input type="number" step="0.1" class="form-control form-control-sm" id="weight" name="weight_kg"
                               min="10" max="350" value="<?= e(old('weight_kg', '62.0')) ?>" required>
                        <div class="invalid-feedback">10–350 kg</div>
                    </div>
                </div>

                <button type="submit" class="btn btn-cc-primary btn-sm w-100 py-2" data-loading-text="Saving vitals...">
                    Save Vitals Entry
                </button>
            </form>
        </div>
    </div>

    <!-- Chart + Historical Table -->
    <div class="col-12 col-lg-8 d-flex flex-column gap-4">
        <?php if (!empty($chartVitals)): ?>
        <div class="cc-card p-4">
            <h3 class="h6 fw-bold mb-3">Vitals History Chart</h3>
            <div style="height: 200px;">
                <canvas id="vitalsHistoryChart"></canvas>
            </div>
        </div>
        <?php endif; ?>

        <div class="cc-card p-4">
            <h3 class="h6 fw-bold mb-3">Recorded Measurements</h3>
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
                                    <td class="text-nowrap"><?= e(date('M d, Y H:i', strtotime($v['recorded_at']))) ?></td>
                                    <td class="fw-semibold"><?= e((string) $v['systolic_bp']) ?>/<?= e((string) $v['diastolic_bp']) ?> mmHg</td>
                                    <td><?= e((string) $v['heart_rate']) ?> bpm</td>
                                    <td><?= e((string) $v['blood_glucose']) ?> mg/dL</td>
                                    <td><?= e((string) $v['weight_kg']) ?> kg</td>
                                    <td><span class="badge text-bg-success"><?= e((string) $v['spo2']) ?>%</span></td>
                                    <td>
                                        <?php if ((int) $v['is_sample'] === 1): ?>
                                            <span class="badge text-bg-light border text-muted">Sample</span>
                                        <?php else: ?>
                                            <span class="badge text-bg-primary bg-opacity-10 text-primary">Logged</span>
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
                    tension: 0.3
                },
                {
                    label: 'Diastolic BP',
                    data: <?= json_encode(array_map(fn($v) => (int) $v['diastolic_bp'], $chartVitals)) ?>,
                    borderColor: '#60A5FA',
                    tension: 0.3
                },
                {
                    label: 'Heart Rate',
                    data: <?= json_encode(array_map(fn($v) => (int) $v['heart_rate'], $chartVitals)) ?>,
                    borderColor: '#0D9488',
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
});
</script>
<?php endif; ?>
