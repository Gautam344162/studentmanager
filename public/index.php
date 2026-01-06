<?php
// public/index.php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../app/models/Student.php';
require_once __DIR__ . '/../app/controllers/StudentController.php';

use Illuminate\Events\Dispatcher;
use Illuminate\Filesystem\Filesystem;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\FileViewFinder;
use Illuminate\View\Factory as ViewFactory;

// Paths
$viewsPath = __DIR__ . '/../app/views';
$cachePath = __DIR__ . '/../cache/views';

// Ensure cache directory exists
if (!is_dir($cachePath)) {
    mkdir($cachePath, 0777, true);
}

// Filesystem
$filesystem = new Filesystem();

// Blade compiler
$bladeCompiler = new BladeCompiler($filesystem, $cachePath);

// Engine resolver
$engineResolver = new EngineResolver();
$engineResolver->register('blade', function () use ($bladeCompiler) {
    return new CompilerEngine($bladeCompiler);
});

// View finder
$finder = new FileViewFinder($filesystem, [$viewsPath]);

// Event dispatcher
$events = new Dispatcher();

// Blade factory (view engine)
$blade = new ViewFactory($engineResolver, $finder, $events);

// Model + controller
$studentModel      = new Student($db_conn);
$studentController = new StudentController($studentModel, $blade);

// Simple routing
$page   = $_GET['page']   ?? 'student';
$action = $_GET['action'] ?? 'index';
$id     = isset($_GET['id']) ? (int) $_GET['id'] : null;

if ($page === 'student') {
    switch ($action) {
        case 'create':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $studentController->store();
            } else {
                $studentController->create();
            }
            break;

        case 'edit':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $studentController->update($id);
            } else {
                $studentController->edit($id);
            }
            break;

        case 'delete':
            $studentController->delete($id);
            break;

        default:
            $studentController->index();
    }
} else {
    $studentController->index();
}
