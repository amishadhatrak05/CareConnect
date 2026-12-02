<?php
/**
 * Patient Overview Dashboard
 */
$bpText = $latestVital
    ? ((int) $latestVital['systolic_bp'] . '/' . (int) $latestVital['diastolic_bp'])
    : '—';
$hrText = $latestVital ? ((int) $latestVital['heart_rate'] . ' bpm') : '—';
$spo2Text = $latestVital ? ((int) $latestVital['spo2'] . '%') : '—';
?>

<!-- Quick Action Banner -->
<div class="cc-card cc-gradient text-white p-4 mb-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <div class="small text-white-50 mb-1">
                Patient ID #PT-<?= e((string) ($user['patient_id'] ?? '')) ?>
                <?php if (!empty($patient['blood_group'])): ?>
                    &bull; Blood Group: <strong><?= e($patient['blood_group']) ?></strong>
                <?php endif; ?>
            </div>
            <h2 class="h4 fw-bold mb-1">Stay on top of your health, <?= e($user['full_name']) ?></h2>
            <p class="small text-white-50 mb-0">Review your latest vitals, upcoming consultations, and medical timeline.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 flex-shrink-0">
            <a href="<?= e(url('/patient/appointments')) ?>" class="btn btn-light text-primary fw-semibold btn-sm px-3 py-2">
                <i class="bi bi-calendar-plus me-1"></i> Book Appointment
            </a>
            <a href="<?= e(url('/patient/vitals')) ?>" class="btn btn-outline-light fw-semibold btn-sm px-3 py-2">
                <i class="bi bi-heart-pulse me-1"></i> Log Vitals
            </a>
        </div>
    </div>
</div>

<!-- KPI Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-card cc-kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-medium">Latest Blood Pressure</div>
                    <div class="fs-4 fw-bold mt-1"><?= e($bpText) ?> <span class="fs-6 fw-normal text-muted">mmHg</span></div>
                </div>
                <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary p-2"><i class="bi bi-activity"></i></span>
            </div>
            <div class="small text-muted mt-2">
                <?= $latestVital ? 'Recorded ' . e(date('M d, Y', strtotime($latestVital['recorded_at']))) : 'No vitals logged yet' ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-card cc-kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-medium">Heart Rate &amp; SpO2</div>
                    <div class="fs-4 fw-bold mt-1"><?= e($hrText) ?> <span class="fs-6 text-success fw-semibold">&bull; <?= e($spo2Text) ?></span></div>
                </div>
                <span class="badge rounded-pill text-bg-success bg-opacity-10 text-success p-2"><i class="bi bi-heart-pulse-fill"></i></span>
            </div>
            <div class="small text-muted mt-2">
                <?= $latestVital ? 'Glucose: ' . e($latestVital['blood_glucose']) . ' mg/dL' : 'Log vitals to track' ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-card cc-kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-medium">Next Appointment</div>
                    <?php if ($nextAppointment): ?>
                        <div class="fs-6 fw-bold text-primary mt-1"><?= e($nextAppointment['doctor_name']) ?></div>
                        <div class="small text-dark"><?= e(date('M d, Y', strtotime($nextAppointment['appointment_date']))) ?> at <?= e(substr($nextAppointment['appointment_time'], 0, 5)) ?></div>
                    <?php else: ?>
                        <div class="fs-6 fw-bold text-muted mt-1">None scheduled</div>
                    <?php endif; ?>
                </div>
                <span class="badge rounded-pill text-bg-info bg-opacity-10 text-info p-2"><i class="bi bi-calendar2-check"></i></span>
            </div>
            <div class="small text-muted mt-2">
                <?= $nextAppointment ? e($nextAppointment['doctor_specialty']) . ' • ' . e($nextAppointment['room']) : 'Book a visit anytime' ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-card cc-kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-medium">Appointments Summary</div>
                    <div class="fs-4 fw-bold mt-1"><?= e((string) $appointmentStats['total']) ?></div>
                </div>
                <span class="badge rounded-pill text-bg-warning bg-opacity-10 text-warning p-2"><i class="bi bi-capsule"></i></span>
            </div>
            <div class="small text-muted mt-2">
                <?= e((string) $appointmentStats['upcoming']) ?> upcoming &bull; <?= e((string) $appointmentStats['completed']) ?> completed &bull; <?= e((string) $activeRxCount) ?> active Rx
            </div>
        </div>
    </div>
</div>

<!-- Chart & Recent Medical History -->
<div class="row g-4">
    <div class="col-12 col-lg-7">
        <div class="cc-card p-4 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h3 class="h6 fw-bold mb-0">Vitals Trend</h3>
                    <div class="small text-muted">Recent Systolic BP &amp; Heart Rate measurements</div>
                </div>
                <a href="<?= e(url('/patient/vitals')) ?>" class="btn btn-sm btn-outline-primary">View All / Log</a>
            </div>

            <?php if (!empty($recentVitals)): ?>
                <div style="height: 240px;">
                    <canvas id="patientVitalsChart"></canvas>
                </div>
            <?php else: ?>
                <div class="cc-empty-state">
                    <i class="bi bi-heart-pulse fs-2 d-block mb-2"></i>
                    No vitals recorded yet. <a href="<?= e(url('/patient/vitals')) ?>">Record your first measurement</a>.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="cc-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="h6 fw-bold mb-0">Recent Medical History</h3>
                    <a href="<?= e(url('/patient/history')) ?>" class="small fw-semibold text-decoration-none">Full Timeline</a>
                </div>

                <?php if (!empty($recentHistory)): ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($recentHistory as $item): ?>
                            <div class="p-3 rounded-3 bg-light border">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold small"><?= e($item['title']) ?></span>
                                    <span class="badge rounded-pill text-bg-secondary text-capitalize"><?= e($item['category']) ?></span>
                                </div>
                                <div class="small text-muted mb-1"><?= e($item['description']) ?></div>
                                <div class="d-flex justify-content-between align-items-center" style="font-size: 0.75rem;">
                                    <span class="text-muted"><?= e(date('M d, Y', strtotime($item['event_date']))) ?></span>
                                    <?php if ((int) $item['is_sample'] === 1): ?>
                                        <span class="badge text-bg-light border text-muted">Sample</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="cc-empty-state">No medical history entries yet.</div>
                <?php endif; ?>
            </div>

            <div class="d-flex gap-2 mt-3 pt-3 border-top">
                <a href="<?= e(url('/patient/prescriptions')) ?>" class="btn btn-outline-primary btn-sm flex-fill">Prescriptions</a>
                <a href="<?= e(url('/patient/profile')) ?>" class="btn btn-outline-secondary btn-sm flex-fill">Update Profile</a>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($recentVitals)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('patientVitalsChart');
    if (!ctx || typeof Chart === 'undefined') return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode(array_map(fn($v) => date('M d', strtotime($v['recorded_at'])), $recentVitals)) ?>,
            datasets: [
                {
                    label: 'Systolic BP (mmHg)',
                    data: <?= json_encode(array_map(fn($v) => (int) $v['systolic_bp'], $recentVitals)) ?>,
                    borderColor: '#0B63CE',
                    backgroundColor: 'rgba(11, 99, 206, 0.12)',
                    tension: 0.35,
                    fill: true
                },
                {
                    label: 'Heart Rate (bpm)',
                    data: <?= json_encode(array_map(fn($v) => (int) $v['heart_rate'], $recentVitals)) ?>,
                    borderColor: '#0D9488',
                    backgroundColor: 'rgba(13, 148, 136, 0.08)',
                    tension: 0.35,
                    fill: false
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
