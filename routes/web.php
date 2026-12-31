<?php
use App\Http\Controllers\{AdminController, AuthController, ClientController, HomeController};
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class,'index'])->name('home');
Route::post('/lead', [HomeController::class,'storeLead'])->middleware('throttle:10,1')->name('lead.store');
Route::get('/{slug}', [HomeController::class,'page'])->whereIn('slug',['privacy','terms','refund']);
Route::get('/login', [AuthController::class,'showLogin'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class,'login'])->middleware(['guest','throttle:10,1']);
Route::post('/logout', [AuthController::class,'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class,'dashboard'])->name('dashboard');
    Route::get('/clients', [AdminController::class,'clients'])->name('clients');
    Route::post('/clients', [AdminController::class,'storeClient'])->name('clients.store');
    Route::get('/licenses', [AdminController::class,'licenses'])->name('licenses');
    Route::post('/licenses', [AdminController::class,'storeLicense'])->name('licenses.store');
    Route::get('/invoices', [AdminController::class,'invoices'])->name('invoices');
    Route::post('/invoices', [AdminController::class,'storeInvoice'])->name('invoices.store');
    Route::get('/invoices/{invoice}/pdf', [AdminController::class,'invoicePdf'])->name('invoices.pdf');
    Route::get('/invoices/{invoice}/print', [AdminController::class,'invoicePrint'])->name('invoices.print');
    Route::get('/leads', [AdminController::class,'leads'])->name('leads');
});
Route::middleware(['auth','role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/', [ClientController::class,'dashboard'])->name('dashboard');
    Route::post('/tickets', [ClientController::class,'storeTicket'])->name('tickets.store');
    Route::get('/invoices/{invoice}/pdf', [ClientController::class,'invoicePdf'])->name('invoices.pdf');
    Route::get('/invoices/{invoice}/print', [ClientController::class,'invoicePrint'])->name('invoices.print');
});
