<?php
$output = shell_exec('php artisan route:list --except-vendor --format=json 2>&1');
$routes = json_decode($output);
foreach ($routes as $r) {
    echo $r->name . "\n";
}
