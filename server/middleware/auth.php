<?php
function requireLogin(?array $user, string $next): void
{
    if (!$user) {
        redirect('/kirish.php?next=' . rawurlencode($next));
    }
}
