<?php

declare(strict_types=1);

use App\App;

require dirname(__DIR__) . '/vendor/autoload.php';

(new App(dirname(__DIR__)))->handle();
