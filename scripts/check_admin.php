<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$u = User::where('email', 'kotonirina45@gmail.com')->first();
if (! $u) {
    echo "NO_USER\n";
    exit(0);
}

echo "NAME: " . $u->name . "\n";
echo "EMAIL: " . $u->email . "\n";
echo "ROLE: " . $u->role . "\n";
$ok = Hash::check('Koto2004@nidot', $u->password) ? 'PASSWORD_OK' : 'PASSWORD_FAIL';
echo $ok . "\n";
echo "HASH: " . $u->password . "\n";
