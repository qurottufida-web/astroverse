<?php
require 'vendor/autoload.php';
$app = new Illuminate\Foundation\Application('C:\\xampp\\htdocs\\AstroVerse');
$app->singleton(Illuminate\Contracts\Http\Kernel::class, Illuminate\Foundation\Http\Kernel::class);
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(Illuminate\Http\Request::capture());
$response->send();
$kernel->terminate(Illuminate\Http\Request::capture(), $response);