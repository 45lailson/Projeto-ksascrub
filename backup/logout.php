<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
if (!is_post()) {
    http_response_code(405);
    exit('Método não permitido.');
}
csrf_validate();
auth_logout();
redirect(base_url('login.php'));
