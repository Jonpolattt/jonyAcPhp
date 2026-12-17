<?php
require __DIR__ . '/../../server/app/admin.php';
require __DIR__ . '/layout/admin-header.php';
require __DIR__ . ($viewing ? '/layout/admin-detail.php' : '/layout/admin.php');
require __DIR__ . '/layout/admin-footer.php';
