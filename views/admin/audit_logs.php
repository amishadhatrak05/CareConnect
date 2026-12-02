<?php
/**
 * Admin System Audit Logs View
 */
$logColors = [
    'info'    => 'text-bg-primary',
    'warning' => 'text-bg-warning',
    'error'   => 'text-bg-danger',
];
?>
<div class="cc-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= e(url('/admin/logs')) ?>" class="btn btn-sm <?= $levelFilter === '' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                All (<?= e((string) ($logCounts['info'] + $logCounts['warning'] + $logCounts['error'])) ?>)
            </a>
            <a href="<?= e(url('/admin/logs?level=info')) ?>" class="btn btn-sm <?= $levelFilter === 'info' ? 'btn-primary' : 'btn-outline-primary' ?>">
                Info (<?= e((string) $logCounts['info']) ?>)
            </a>
            <a href="<?= e(url('/admin/logs?level=warning')) ?>" class="btn btn-sm <?= $levelFilter === 'warning' ? 'btn-warning' : 'btn-outline-warning' ?>">
                Warning (<?= e((string) $logCounts['warning']) ?>)
            </a>
            <a href="<?= e(url('/admin/logs?level=error')) ?>" class="btn btn-sm <?= $levelFilter === 'error' ? 'btn-danger' : 'btn-outline-danger' ?>">
                Error (<?= e((string) $logCounts['error']) ?>)
            </a>
        </div>

        <form method="GET" action="<?= e(url('/admin/logs')) ?>" class="d-flex gap-2">
            <?php if ($levelFilter !== ''): ?>
                <input type="hidden" name="level" value="<?= e($levelFilter) ?>">
            <?php endif; ?>
            <input type="text" name="q" class="form-control form-control-sm" value="<?= e($search) ?>" placeholder="Search action, message, email...">
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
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
                            <td class="text-muted text-nowrap"><?= e($log['created_at']) ?></td>
                            <td><span class="badge <?= e($logColors[$log['level']] ?? 'text-bg-secondary') ?> text-uppercase"><?= e($log['level']) ?></span></td>
                            <td class="fw-semibold text-nowrap"><?= e($log['action']) ?></td>
                            <td>
                                <?php if (!empty($log['email'])): ?>
                                    <div class="fw-medium"><?= e($log['full_name']) ?></div>
                                    <div class="text-muted"><?= e($log['email']) ?> (<?= e($log['role']) ?>)</div>
                                <?php else: ?>
                                    <span class="text-muted">System / Guest</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($log['message']) ?></td>
                            <td class="text-muted"><?= e($log['ip_address'] ?: '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="cc-empty-state">No audit logs matched your filter.</div>
    <?php endif; ?>
</div>
