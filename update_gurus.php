<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

use App\Models\User;
use App\Models\Guru;
use Illuminate\Support\Facades\Hash;

// Update existing guru (id 2, guru@gmail.com)
$user1 = User::where('email', 'guru@gmail.com')->first();
if ($user1) {
    $user1->name = 'Mam Ayunda';
    $user1->save();
    
    $guru1 = Guru::where('user_id', $user1->id)->first();
    if ($guru1) {
        $guru1->nama = 'Mam Ayunda';
        $guru1->save();
    }
}

// Data for new gurus
$newGurus = [
    ['name' => 'Pak Giarto', 'email' => 'giarto@gmail.com'],
    ['name' => 'Mam Ririn', 'email' => 'ririn@gmail.com'],
    ['name' => 'Mam Melly', 'email' => 'melly@gmail.com']
];

foreach ($newGurus as $data) {
    // Check if exists first
    $user = User::where('email', $data['email'])->first();
    if (!$user) {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make('password'),
            'role' => 'guru'
        ]);
        
        Guru::create([
            'user_id' => $user->id,
            'nama' => $data['name'],
            'nip' => '-',
        ]);
        echo "Created " . $data['name'] . "\n";
    }
}

echo "Done updating gurus.\n";
