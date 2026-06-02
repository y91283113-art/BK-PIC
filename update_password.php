<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;

$siswa = Siswa::where('nis', '20510')->first();
if ($siswa && $siswa->user) {
    // Generate secure password like BK20510
    $secure_password = 'BK' . $siswa->nis;
    $siswa->user->update([
        'password' => Hash::make($secure_password)
    ]);
    echo "Password updated successfully to: " . $secure_password;
} else {
    echo "Siswa not found!";
}
