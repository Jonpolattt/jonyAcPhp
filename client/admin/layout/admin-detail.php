<div class="card">
    <div class="card-header"><h4><?= $row ? 'Yozuv №' . e($row['id']) : 'Yozuv topilmadi' ?></h4></div>
    <div class="card-body">
        <?php if ($row): ?>
            <dl class="admin-record-fields">
                <?php foreach ($fields as $key=>$caption): ?>
                    <div><dt><?= e($caption) ?></dt>
                        <dd><?= e(isset($options[$key]) ? ($options[$key][$row[$key]] ?? '—') : ($row[$key] === '' ? '—' : $row[$key])) ?></dd>
                    </div>
                <?php endforeach; ?>
                <?php if ($section === 'users'): ?>
                    <div><dt>Rol</dt><dd><?= $row['role'] === 'admin' ? 'Administrator' : 'Foydalanuvchi' ?></dd></div>
                <?php endif; ?>
            </dl>
            <div class="admin-detail-actions">
                <a class="btn btn-outline-primary" href="<?= e($listUrl) ?>"><i data-feather="arrow-left" aria-hidden="true"></i> Ro‘yxatga qaytish</a>
                <?php require __DIR__ . '/admin-actions.php'; ?>
            </div>
        <?php else: ?>
            <a class="btn btn-outline-primary" href="<?= e($listUrl) ?>"><i data-feather="arrow-left" aria-hidden="true"></i> Ro‘yxatga qaytish</a>
        <?php endif; ?>
    </div>
</div>
