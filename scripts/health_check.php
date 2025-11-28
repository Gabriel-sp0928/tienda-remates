<?php
/**
 * Health Check - Verifica que el sistema está listo
 * Ejecutar: php scripts/health_check.php
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

echo "\n========== HEALTH CHECK ==========\n\n";

// 1. Verificar que la tabla users existe y tiene datos
$users_count = User::count();
echo "✓ Usuarios en la BD: $users_count\n";

// 2. Verificar que existe el usuario admin
$admin = User::where('email', 'admin@remates.test')->first();
if ($admin) {
    echo "✓ Usuario admin encontrado:\n";
    echo "  - ID: {$admin->id}\n";
    echo "  - Email: {$admin->email}\n";
    echo "  - Role: {$admin->role}\n";
    echo "  - Es Admin: " . ($admin->role == 1 ? "SÍ ✓" : "NO ✗") . "\n";
} else {
    echo "✗ Usuario admin NO encontrado\n";
}

// 3. Verificar que existe un cliente de prueba
$client = User::where('email', 'client@remates.test')->first();
if ($client) {
    echo "\n✓ Usuario cliente encontrado:\n";
    echo "  - ID: {$client->id}\n";
    echo "  - Email: {$client->email}\n";
    echo "  - Role: {$client->role}\n";
} else {
    echo "\n⚠ Usuario cliente NO encontrado\n";
}

// 4. Verificar productos
$productos = \App\Models\Producto::count();
echo "\n✓ Productos en la BD: $productos\n";

// 5. Verificar tipos de producto
$tipos = \App\Models\TipoProducto::count();
echo "✓ Tipos de producto: $tipos\n";

echo "\n========== SERVER READY ==========\n";
echo "URL: http://127.0.0.1:8000\n";
echo "Admin Login: admin@remates.test / password123\n";
echo "Admin Panel: http://127.0.0.1:8000/admin/productos\n";
echo "\n";
