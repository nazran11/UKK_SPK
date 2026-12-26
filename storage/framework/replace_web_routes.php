<?php

file_put_contents('routes/web.php', <<<'PHP'
<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

require __DIR__.'/auth.php';
require __DIR__.'/shared.php';
require __DIR__.'/admin.php';
require __DIR__.'/petugas.php';
require __DIR__.'/siswa.php';
PHP);
