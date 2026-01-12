<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../lib/admin.php';

admin_logout();
redirect('/admin/login.php');

