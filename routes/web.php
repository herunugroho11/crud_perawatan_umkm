
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeralatanController;

Route::get('/', function () {
    return redirect()->route('peralatan.index');
});

Route::resource('peralatan', PeralatanController::class);
