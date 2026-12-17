<div class="admin-row-actions">
    <?php if (!$viewing): ?>
        <a class="btn btn-sm btn-outline-primary" href="<?= e($listUrl.'&view='.$row['id']) ?>">
            <i data-feather="eye" aria-hidden="true"></i> Ko‘rish
        </a>
    <?php endif; ?>
    <?php if (($row['role'] ?? '') !== 'admin'): ?>
        <a class="btn btn-sm btn-outline-primary" href="<?= e($listUrl.'&edit='.$row['id']) ?>">
            <i data-feather="edit-2" aria-hidden="true"></i> O‘zgartirish
        </a>
        <button class="btn btn-sm btn-outline-danger" type="button"
            data-record-id="<?= e($row['id']) ?>">
            <i data-feather="trash-2" aria-hidden="true"></i> O‘chirish
        </button>
    <?php endif; ?>
</div>
