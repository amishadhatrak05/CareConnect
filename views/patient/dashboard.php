<?php
/**
 * Patient Overview Dashboard
 */
$bpText   = $latestVital ? ((int) $latestVital['systolic_bp'] . '/' . (int) $latestVital['diastolic_bp']) : '—';
$hrText   = $latestVital ? ((int) $latestVital['heart_rate'] . ' bpm') : '—';
$spo2Text = $latestVital ? ((int) $latestVital['spo2'] . '%') : '—';
?>

<!-- Patient Hero Welcome Banner -->
<div class="cc-hero-banner cc-hero-patient text-white p-4 p-md-4 mb-4">
    <div class="position-relative d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 small mb-2">
                <span class="cc-hero-pill cc-tabular">
                    Patient ID #PT-<?= e((string) ($user['patient_id'] ?? '')) ?>
                </span>
                <?php if (!empty($patient['blood_group'])): ?>
                    <span class="badge rounded-pill bg-white text-primary fw-semibold px-3 py-1">
                        <i class="bi bi-droplet-fill text-danger me-1"></i>Blood Group: <?= e($patient['blood_group']) ?>
                    </span>
                <?php endif; ?>
                <?php if (!empty($patient['allergies'])): ?>
                    <span class="badge rounded-pill bg-warning text-dark fw-semibold px-3 py-1">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>Allergies on file
                    </span>
                <?php endif; ?>
            </div>
            <h2 class="h4 fw-bold mb-1 cc-heading">Stay on top of your health, <?= e($user['full_name']) ?></h2>
            <p class="small mb-0" style="color: #DBEAFE;">Review your latest vital signs, upcoming consultations, active prescriptions, and clinical history.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 flex-shrink-0">
            <a href="<?= e(url('/patient/appointments')) ?>" class="btn btn-light text-primary fw-semibold btn-sm px-3 py-2 shadow-sm">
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
        <div class="cc-stat-card accent-blue p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small text-muted fw-semibold">Latest Blood Pressure</div>
                    <div class="fs-3 fw-bold mt-1 cc-tabular"><?= e($bpText) ?> <span class="fs-6 fw-normal text-muted">mmHg</span></div>
                </div>
                <div class="cc-stat-icon cc-icon-blue"><i class="bi bi-activity"></i></div>
            </div>
            <div class="small text-muted mt-2 pt-2 border-top">
                <i class="bi bi-clock me-1"></i><?= $latestVital ? 'Recorded ' . e(date('M d, Y', strtotime($latestVital['recorded_at']))) : 'No vitals logged yet' ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-stat-card accent-teal p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small text-muted fw-semibold">Heart Rate &amp; SpO2</div>
                    <div class="fs-3 fw-bold mt-1 cc-tabular"><?= e($hrText) ?> <span class="fs-6 text-success fw-semibold">&bull; <?= e($spo2Text) ?></span></div>
                </div>
                <div class="cc-stat-icon cc-icon-teal"><i class="bi bi-heart-pulse-fill"></i></div>
            </div>
            <div class="small text-muted mt-2 pt-2 border-top">
                <i class="bi bi-droplet me-1"></i><?= $latestVital ? 'Glucose: ' . e($latestVital['blood_glucose']) . ' mg/dL' : 'Log vitals to track' ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-stat-card accent-navy p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="min-w-0">
                    <div class="small text-muted fw-semibold">Next Appointment</div>
                    <?php if ($nextAppointment): ?>
                        <div class="fs-6 fw-bold text-primary mt-1 text-truncate"><?= e($nextAppointment['doctor_name']) ?></div>
                        <div class="small text-dark fw-medium cc-tabular">
                            <?= e(date('M d, Y', strtotime($nextAppointment['appointment_date']))) ?> at <?= e(substr($nextAppointment['appointment_time'], 0, 5)) ?>
                        </div>
                    <?php else: ?>
                        <div class="fs-6 fw-bold text-muted mt-1">None scheduled</div>
                    <?php endif; ?>
                </div>
                <div class="cc-stat-icon cc-icon-navy"><i class="bi bi-calendar2-check"></i></div>
            </div>
            <div class="small text-muted mt-2 pt-2 border-top text-truncate">
                <?= $nextAppointment ? e($nextAppointment['doctor_specialty']) . ' • ' . e($nextAppointment['room']) : 'Book a visit anytime' ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-stat-card accent-amber p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small text-muted fw-semibold">Visits &amp; Prescriptions</div>
                    <div class="fs-3 fw-bold mt-1 cc-tabular"><?= e((string) $appointmentStats['total']) ?> <span class="fs-6 fw-normal text-muted">visits</span></div>
                </div>
                <div class="cc-stat-icon cc-icon-amber"><i class="bi bi-capsule"></i></div>
            </div>
            <div class="small text-muted mt-2 pt-2 border-top">
                <?= e((string) $appointmentStats['upcoming']) ?> upcoming &bull; <?= e((string) $appointmentStats['completed']) ?> completed &bull; <?= e((string) $activeRxCount) ?> active Rx
            </div>
        </div>
    </div>
</div>

<!-- Chart & Recent Medical History -->
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-7">
        <div class="cc-card p-4 h-100">
            <div class="cc-card-header">
                <div>
                    <h3 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Vitals Trend</h3>
                    <div class="small text-muted">Systolic BP &amp; Heart Rate across your latest measurements</div>
                </div>
                <a href="<?= e(url('/patient/vitals')) ?>" class="btn btn-sm btn-outline-primary rounded-3">Log / View All</a>
            </div>

            <?php if (!empty($recentVitals)): ?>
                <div style="height: 260px;">
                    <canvas id="patientVitalsChart"></canvas>
                </div>
            <?php else: ?>
                <div class="cc-empty-state">
                    <i class="bi bi-heart-pulse fs-2 d-block mb-2 text-primary"></i>
                    No vitals recorded yet. <a href="<?= e(url('/patient/vitals')) ?>" class="fw-semibold">Record your first measurement</a>.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="cc-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="cc-card-header">
                    <div>
                        <h3 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-clock-history text-primary me-2"></i>Recent Medical History</h3>
                        <div class="small text-muted">Latest timeline entries</div>
                    </div>
                    <a href="<?= e(url('/patient/history')) ?>" class="small fw-semibold text-decoration-none">View Timeline</a>
                </div>

                <?php if (!empty($recentHistory)): ?>
                    <div class="cc-timeline">
                        <?php foreach ($recentHistory as $item): ?>
                            <div class="cc-timeline-item">
                                <span class="cc-timeline-dot"></span>
                                <div class="p-3 rounded-3 bg-light border">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                        <span class="fw-semibold small text-dark"><?= e($item['title']) ?></span>
                                        <span class="cc-badge cc-badge-secondary text-capitalize"><?= e($item['category']) ?></span>
                                    </div>
                                    <div class="small text-muted mb-1"><?= e($item['description']) ?></div>
                                    <div class="d-flex justify-content-between align-items-center" style="font-size: 0.74rem;">
                                        <span class="text-muted cc-tabular"><?= e(date('M d, Y', strtotime($item['event_date']))) ?></span>
                                        <?php if ((int) $item['is_sample'] === 1): ?>
                                            <span class="cc-badge cc-badge-secondary" style="padding: 0.15rem 0.5rem;">Sample</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="cc-empty-state">No medical history entries yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Row -->
<div class="row g-3">
    <div class="col-12 col-sm-6 col-lg-3">
        <a href="<?= e(url('/patient/appointments')) ?>" class="cc-quick-action">
            <div class="cc-stat-icon cc-icon-blue"><i class="bi bi-calendar2-plus"></i></div>
            <div>
                <div class="fw-semibold small">Book Consultation</div>
                <div class="text-muted" style="font-size: 0.75rem;">Search doctors &amp; slots</div>
            </div>
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a href="<?= e(url('/patient/vitals')) ?>" class="cc-quick-action">
            <div class="cc-stat-icon cc-icon-teal"><i class="bi bi-heart-pulse"></i></div>
            <div>
                <div class="fw-semibold small">Record Vitals</div>
                <div class="text-muted" style="font-size: 0.75rem;">BP, pulse, glucose, SpO2</div>
            </div>
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a href="<?= e(url('/patient/prescriptions')) ?>" class="cc-quick-action">
            <div class="cc-stat-icon cc-icon-amber"><i class="bi bi-capsule"></i></div>
            <div>
                <div class="fw-semibold small">My Prescriptions</div>
                <div class="text-muted" style="font-size: 0.75rem;">Dosages &amp; refills left</div>
            </div>
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a href="<?= e(url('/patient/profile')) ?>" class="cc-quick-action">
            <div class="cc-stat-icon cc-icon-navy"><i class="bi bi-person-vcard"></i></div>
            <div>
                <div class="fw-semibold small">Emergency Profile</div>
                <div class="text-muted" style="font-size: 0.75rem;">Blood group &amp; allergies</div>
            </div>
        </a>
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
                    backgroundColor: 'rgba(11, 99, 206, 0.10)',
                    borderWidth: 2.5,
                    pointRadius: 4,
                    tension: 0.35,
                    fill: true
                },
                {
                    label: 'Heart Rate (bpm)',
                    data: <?= json_encode(array_map(fn($v) => (int) $v['heart_rate'], $recentVitals)) ?>,
                    borderColor: '#0D9488',
                    backgroundColor: 'rgba(13, 148, 136, 0.08)',
                    borderWidth: 2.5,
                    pointRadius: 4,
                    tension: 0.35,
                    fill: false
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
