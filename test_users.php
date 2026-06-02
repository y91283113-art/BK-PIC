<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$users = App\Models\User::all();
foreach($users as $u) {
  echo $u->email . " - " . $u->role . "\n";
}
$siswa = App\Models\Siswa::all();
foreach($siswa as $s) {
  echo $s->nis . " - " . $s->nama . "\n";
}
