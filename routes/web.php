<?php

use App\Http\Controllers\MyController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\ReportsController;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;


#Datatable Routes
Route::get('/list/{menuURL}', function (Request $request) {
    $menuURL_raw = $request->path();
    $menuURL = '/'.$menuURL_raw;
    $menu = DB::table('Security_tblAppMenu')->where('MenuURL', $menuURL)->where('isActive',1)->where('isDatatable',1)->first();
    if(!$menu){
        abort(404);
    }
    $componentt = strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $menu->MenuName));
    return view('dynamic_datatable', [
        'title' => $menu->Title,
        'componentt' => $componentt,
        'isHF' => $menu->IsHFOwnPortfolio,
        'tableName' => $menu->MenuName,
    ]);
})->where('menuURL', '.*');

#Datatable (Setups) Routes
Route::get('/setup/{URL}', function ($URL) {
    return view('dynamic_setup_datatable', [
        'URL' => $URL,
    ]);
});

#Non-Datatable Routes
$route_results = DB::table('Security_tblAppMenu')->select('MenuURL', 'MenuName')->where('isActive',1)->where('isDatatable',0)->get();
foreach ($route_results as $item){
    Route::get($item->MenuURL, [MyController::class,$item->MenuName])->name($item->MenuName);
}

#PDF route
Route::get('/generate-pdf', [PdfController::class, 'generateInvoice']);

#share limit route
Route::get('download/share_limit/{date}', [MyController::class, 'shareLimit'])->name('sharelimit');

#investor certificate route
Route::get('download/investor_certificate', [MyController::class, 'investor_certificate'])->name('investor_cert');

#nav_letter preview route
Route::get('download/nav_letter_preview', [MyController::class, 'nav_letter'])->name('nav_letter');

#inv cert preview route 
Route::get('download/inv_cert_preview', [MyController::class, 'inv_cert_preview'])->name('investor_cert_preview');

#experimental inv cert data check route 
Route::get('download/inv_cert_data_check', [MyController::class, 'inv_cert_data'])->name('investor_cert_data');



#Auth Routes
// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::view('/dashboard', 'dashboard')->name('dashboard');
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';