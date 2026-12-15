<?php

declare(strict_types=1);

require_once __DIR__ . '/Config/Env.php';
require_once __DIR__ . '/Database/Connection.php';
require_once __DIR__ . '/Repositories/DashboardRepository.php';

\App\Config\Env::load(dirname(__DIR__) . '/.env');

date_default_timezone_set('America/Sao_Paulo');

