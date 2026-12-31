<?php
use App\Http\Controllers\{AdminController, AuthController, ClientController, HomeController, ProfileController, TicketController};
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/sitemap.xml', [HomeController::class,'sitemap'])->name('sitemap');
Route::post('/lead', [HomeController::class,'storeLead'])->middleware('throttle:10,1')->name('lead.store');
Route::get('/{slug}', [HomeController::class,'page'])->whereIn('slug',['privacy','terms','refund']);
Route::get('/login', [AuthController::class,'showLogin'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class,'login'])->middleware(['guest','throttle:10,1']);
Route::get('/forgot-password', [AuthController::class,'showForgotPassword'])->middleware('guest')->name('password.request');
Route::post('/forgot-password', [AuthController::class,'sendResetLink'])->middleware(['guest','throttle:5,1'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class,'showResetPassword'])->middleware('guest')->name('password.reset');
Route::post('/reset-password', [AuthController::class,'resetPassword'])->middleware(['guest','throttle:10,1'])->name('password.update');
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
    Route::post('/leads/{lead}/status', [AdminController::class,'leadStatus'])->name('leads.status');
    Route::get('/leads/{lead}/convert', [AdminController::class,'leadConvertForm'])->name('leads.convert.form');
    Route::post('/leads/{lead}/convert', [AdminController::class,'convertLead'])->name('leads.convert');
    Route::post('/invoices/{invoice}/payments', [AdminController::class,'storePayment'])->name('invoices.payments.store');
    Route::get('/tickets', [TicketController::class,'adminIndex'])->name('tickets');
    Route::post('/tickets', [TicketController::class,'adminStore'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class,'adminShow'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [TicketController::class,'adminReply'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/status', [TicketController::class,'adminStatus'])->name('tickets.status');
    Route::get('/reports', [AdminController::class,'reports'])->name('reports');
    Route::get('/reports/export', [AdminController::class,'reportsExport'])->name('reports.export');
    Route::get('/settings', [AdminController::class,'settings'])->name('settings');
    Route::post('/settings', [AdminController::class,'updateSettings'])->name('settings.update');
    Route::get('/profile', [ProfileController::class,'show'])->name('profile');
    Route::post('/profile', [ProfileController::class,'update'])->name('profile.update');
    Route::post('/profile/photo/remove', [ProfileController::class,'removePhoto'])->name('profile.photo.remove');
    Route::post('/profile/password', [ProfileController::class,'updatePassword'])->middleware('throttle:10,1')->name('profile.password');
});
Route::middleware(['auth','role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/', [ClientController::class,'dashboard'])->name('dashboard');
    Route::get('/tickets', [TicketController::class,'clientIndex'])->name('tickets');
    Route::post('/tickets', [TicketController::class,'clientStore'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class,'clientShow'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [TicketController::class,'clientReply'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/status', [TicketController::class,'clientStatus'])->name('tickets.status');
    Route::get('/invoices/{invoice}/pdf', [ClientController::class,'invoicePdf'])->name('invoices.pdf');
    Route::get('/invoices/{invoice}/print', [ClientController::class,'invoicePrint'])->name('invoices.print');
    Route::get('/profile', [ProfileController::class,'show'])->name('profile');
    Route::post('/profile', [ProfileController::class,'update'])->name('profile.update');
    Route::post('/profile/photo/remove', [ProfileController::class,'removePhoto'])->name('profile.photo.remove');
    Route::post('/profile/password', [ProfileController::class,'updatePassword'])->middleware('throttle:10,1')->name('profile.password');
});
