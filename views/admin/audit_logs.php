<?php
/**
 * Admin System Audit Logs View
 */
$logColors = [
    'info'    => 'cc-badge-primary',
    'warning' => 'cc-badge-warning',
    'error'   => 'cc-badge-danger',
];
?>
<div class="cc-card p-4">
    <div class="cc-card-header">
        <div class="cc-filter-pills">
            <a href="<?= e(url('/admin/logs')) ?>" class="cc-filter-pill cc-tabular <?= $levelFilter === '' ? 'active' : '' ?>">
                All (<?= e((string) ($logCounts['info'] + $logCounts['warning'] + $logCounts['error'])) ?>)
            </a>
            <a href="<?= e(url('/admin/logs?level=info')) ?>" class="cc-filter-pill cc-tabular <?= $levelFilter === 'info' ? 'active' : '' ?>">
                Info (<?= e((string) $logCounts['info']) ?>)
            </a>
            <a href="<?= e(url('/admin/logs?level=warning')) ?>" class="cc-filter-pill cc-tabular <?= $levelFilter === 'warning' ? 'active' : '' ?>">
                Warning (<?= e((string) $logCounts['warning']) ?>)
            </a>
            <a href="<?= e(url('/admin/logs?level=error')) ?>" class="cc-filter-pill cc-tabular <?= $levelFilter === 'error' ? 'active' : '' ?>">
                Error (<?= e((string) $logCounts['error']) ?>)
            </a>
        </div>

        <form method="GET" action="<?= e(url('/admin/logs')) ?>" class="d-flex gap-2">
            <?php if ($levelFilter !== ''): ?>
                <input type="hidden" name="level" value="<?= e($levelFilter) ?>">
            <?php endif; ?>
            <input type="text" name="q" class="form-control form-control-sm" value="<?= e($search) ?>" placeholder="Search action, message, email...">
            <button type="submit" class="btn btn-primary btn-sm px-3">Search</button>
        </form>
    </div>

    <?php if (!empty($logs)): ?>
        <div class="table-responsive">
            <table class="table cc-table align-middle small mb-0">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>Level</th>
                        <th>Action</th>
                        <th>Actor</th>
                        <th>Message</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td class="text-muted text-nowrap cc-tabular"><?= e($log['created_at']) ?></td>
                            <td><span class="cc-badge <?= e($logColors[$log['level']] ?? 'cc-badge-secondary') ?> text-uppercase"><?= e($log['level']) ?></span></td>
                            <td class="fw-semibold text-nowrap"><?= e($log['action']) ?></td>
                            <td>
                                <?php if (!empty($log['email'])): ?>
                                    <div class="fw-medium text-dark"><?= e($log['full_name']) ?></div>
                                    <div class="text-muted"><?= e($log['email']) ?> (<?= e($log['role']) ?>)</div>
                                <?php else: ?>
                                    <span class="text-muted">System / Guest</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($log['message']) ?></td>
                            <td class="text-muted cc-tabular"><?= e($log['ip_address'] ?: '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="cc-empty-state">No audit logs matched your filter.</div>
    <?php endif; ?>
</div>
