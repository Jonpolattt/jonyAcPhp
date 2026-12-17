<dialog class="admin-confirm" id="delete-record" aria-labelledby="delete-record-title" aria-describedby="delete-record-description">
    <div class="modal-header">
        <h5 class="modal-title" id="delete-record-title"><i data-feather="trash-2" aria-hidden="true"></i> Yozuvni o‘chirish</h5>
        <button type="button" class="close" data-close-confirm aria-label="Yopish"><span aria-hidden="true">&times;</span></button>
    </div>
    <div class="modal-body">
        <p id="delete-record-description">Bu yozuvni o‘chirmoqchimisiz? O‘chirilgan yozuvni qaytarib bo‘lmaydi.</p>
        <?php if ($section === 'lessons'): ?><p>Dars bilan birga uning natijalari ham o‘chiriladi.</p><?php endif; ?>
        <?php if ($section === 'users'): ?><p>Hisob bilan birga dars natijalari va saqlangan loyihalar ham o‘chiriladi.</p><?php endif; ?>
    </div>
    <form method="post" action="<?= e($listUrl) ?>" class="modal-footer">
        <?= csrfField() ?>
        <input type="hidden" name="id" value="">
        <button type="button" class="btn btn-secondary" data-close-confirm autofocus>Bekor qilish</button>
        <button type="submit" class="btn btn-danger" name="action" value="delete" disabled>
            <i data-feather="trash-2" aria-hidden="true"></i> Ha, o‘chirish
        </button>
    </form>
</dialog>
