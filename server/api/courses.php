<?php
require_once __DIR__ . '/../middleware/api.php';
require __DIR__ . '/../app/catalog.php';

if ($action !== 'catalog') {
    unknownAction();
}
respond(courseCatalog());
