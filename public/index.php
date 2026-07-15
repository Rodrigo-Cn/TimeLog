<?php

declare(strict_types=1);

use Core\Application;

require_once __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/../routes/web.php';

(new Application())->bootstrap();