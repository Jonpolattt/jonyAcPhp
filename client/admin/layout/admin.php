<?php if ($error !== ''): ?><p class="alert alert-danger" role="alert"><?= e($error) ?></p><?php endif; ?>
        <div class="card">
            <div class="card-header"><h4><?= $editing ? 'Tahrirlash' : 'Qo‘shish' ?></h4></div>
            <div class="card-body">
            <form method="post" action="<?= e($listUrl.($editing ? '&edit='.$editing['id'] : '')) ?>">
                <?= csrfField() ?>
                <?php if ($editing): ?><input type="hidden" name="id" value="<?= e($editing['id']) ?>"><?php endif; ?>
                <div class="form-row">
                    <?php foreach ($fields as $key=>$caption): ?>
                        <label class="form-group <?= in_array($key,['description','outcomes'],true) ? 'col-12' : 'col-md-6 col-xl-4' ?>"><?= e($caption) ?>
                            <?php $fieldValue = $editing[$key] ?? ''; ?>
                            <?php if (isset($options[$key])): ?>
                                <select class="form-control" name="<?= e($key) ?>" <?= in_array($key,$optional,true) ? "" : "required" ?>><option value="">Tanlang</option>
                                    <?php foreach ($options[$key] as $option=>$name): ?>
                                        <option value="<?= e($option) ?>" <?= (string) $fieldValue === (string) $option ? 'selected' : '' ?>><?= e($name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php elseif (in_array($key,['description','outcomes'],true)): ?>
                                <textarea class="form-control" name="<?= e($key) ?>" rows="4" maxlength="<?= e($limits[$key]) ?>" required><?= e($fieldValue) ?></textarea>
                            <?php else: ?>
                                <input class="form-control" name="<?= e($key) ?>" value="<?= e($fieldValue) ?>"
                                    <?php if ($key === 'email'): ?>type="email" maxlength="191"
                                    <?php else: ?>maxlength="<?= e($limits[$key]) ?>"<?php endif; ?>
                                    <?= in_array($key,$optional,true) ? '' : 'required' ?>>
                            <?php endif; ?>
                        </label>
                    <?php endforeach; ?>
                    <?php if ($section === 'users'): ?><label class="form-group col-md-6 col-xl-4">Parol
                        <input class="form-control" type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" <?= $editing ? '' : 'required' ?>>
                    </label><?php endif; ?>
                </div>
                <div class="mt-2">
                    <button class="btn btn-primary" name="action" value="<?= $editing ? 'update' : 'create' ?>">Saqlash</button>
                    <?php if ($editing): ?><a class="btn btn-light" href="<?= e($listUrl) ?>">Bekor qilish</a><?php endif; ?>
                </div>
            </form>
            </div>
        </div>
    <div class="card">
        <div class="card-header"><h4><?= e($title) ?> (<?= count($rows) ?>)</h4></div>
        <div class="card-body">
        <?php if (!$rows): ?><p>Hozircha yozuvlar yo‘q.</p><?php else: ?>
            <div class="table-responsive"><table class="table table-striped">
                <thead><tr>
                    <?php foreach ($listFields as $caption): ?><th scope="col"><?= e($caption) ?></th><?php endforeach; ?>
                    <th scope="col">Amallar</th>
                </tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?><tr>
                    <?php foreach ($listFields as $key=>$caption): ?>
                        <td><?= e(isset($options[$key]) ? ($options[$key][$row[$key]] ?? '—') : (in_array($key,['description','outcomes'],true) ? 'Ko‘rish sahifasida' : $row[$key])) ?></td>
                    <?php endforeach; ?>
                    <td><?php require __DIR__ . '/admin-actions.php'; ?></td>
                </tr><?php endforeach; ?>
                </tbody>
            </table></div>
        <?php endif; ?>
        </div>
    </div>
