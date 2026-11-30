<?php declare(strict_types=1);

use Symfony\Component\ErrorHandler\Debug;
use Symfony\Component\HttpFoundation\Request;
use T3G\Bundle\TemplateBundle\Dev\Kernel;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

Debug::enable();

$kernel = new Kernel('dev', true);
$request = Request::createFromGlobals();
$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
