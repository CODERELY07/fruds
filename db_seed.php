<?php

use App\Core\UserSeeder;

require_once __DIR__ . '/vendor/autoload.php';

echo "Starting seeding...\n";

$seeder = new UserSeeder();
$seeder->run();

echo "Seeding completed.";