<?php

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\DepositController;
use App\Http\Controllers\Admin\DisputeController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettlementController;
use App\Http\Controllers\Admin\StationController;
use App\Http\Controllers\Admin\StationRequestController;
use App\Http\Controllers\Admin\AdminVerifyController;
use App\Http\Controllers\Admin\SubscriptionRequestController as AdminSubscriptionRequest;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboard;
use App\Http\Controllers\Customer\ReportController as CustomerReport;
use App\Http\Controllers\Customer\SettingsController as CustomerSettings;
use App\Http\Controllers\Customer\StationsController as CustomerStations;
use App\Http\Controllers\Customer\VehicleController;
use App\Http\Controllers\Customer\WalletController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Station\AttendantController as StationAttendant;
use App\Http\Controllers\Station\DashboardController as StationDashboard;
use App\Http\Controllers\Station\ReportController as StationReport;
use App\Http\Controllers\Station\SettlementController as StationSettlement;
use App\Http\Controllers\Station\ShiftController;
use App\Http\Controllers\Station\TransactionController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\SubscriptionRequestController;
use Illuminate\Support\Facades\Route;

// Locale
Route::get('/locale/{locale}', [LocaleController::class, 'set'])->name('locale.set')->where('locale', 'en|ar');

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/plans', [HomeController::class, 'plans'])->name('plans');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');

Route::get('/subscription', [SubscriptionRequestController::class, 'form'])->name('subscription.request');
Route::post('/subscription', [SubscriptionRequestController::class, 'submit'])->name('subscription.submit');
Route::post('/subscription/station-request', [SubscriptionRequestController::class, 'submitStationRequest'])->name('subscription.station-request');
Route::get('/subscription/status', [SubscriptionRequestController::class, 'statusForm'])->name('subscription.status');
Route::post('/subscription/status', [SubscriptionRequestController::class, 'statusCheck'])->name('subscription.status.check');
Route::get('/subscription/station-status', [SubscriptionRequestController::class, 'statusForm'])->name('subscription.station-status');
Route::post('/subscription/station-status', [SubscriptionRequestController::class, 'stationStatusCheck'])->name('subscription.station-status.check');
Route::post('/subscription/set-password', [SubscriptionRequestController::class, 'setPassword'])->name('subscription.set-password');
Route::get('/subscription/station-set-password', fn () => redirect()->route('subscription.status'))->name('subscription.station-set-password.get');
Route::post('/subscription/station-set-password', [SubscriptionRequestController::class, 'setStationPassword'])->name('subscription.station-set-password');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/admin/login', [LoginController::class, 'showAdminLoginForm'])->name('login.admin');
Route::get('/customer/login', [LoginController::class, 'showCustomerLoginForm'])->name('login.customer');
Route::get('/station/login', [LoginController::class, 'showStationLoginForm'])->name('login.station');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Admin (Blade only) – requires auth + admin role + optional admin access password
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/verify', [AdminVerifyController::class, 'showForm'])->name('verify');
    Route::post('/verify', [AdminVerifyController::class, 'verify'])->name('verify.submit');
    Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/subscription-requests', [AdminSubscriptionRequest::class, 'index'])->name('subscription-requests.index');
    Route::get('/subscription-requests/{subscription_request}', [AdminSubscriptionRequest::class, 'show'])->name('subscription-requests.show');
    Route::get('/station-requests', [StationRequestController::class, 'index'])->name('station-requests.index');
    Route::get('/station-requests/{station_request}', [StationRequestController::class, 'show'])->name('station-requests.show');
    Route::post('/station-requests/{station_request}/approve', [StationRequestController::class, 'approve'])->name('station-requests.approve');
    Route::post('/station-requests/{station_request}/reject', [StationRequestController::class, 'reject'])->name('station-requests.reject');
    Route::get('/subscription-requests/{subscription_request}/proof', [AdminSubscriptionRequest::class, 'proof'])->name('subscription-requests.proof');
    Route::post('/subscription-requests/{subscription_request}/approve', [AdminSubscriptionRequest::class, 'approve'])->name('subscription-requests.approve');
    Route::post('/subscription-requests/{subscription_request}/reject', [AdminSubscriptionRequest::class, 'reject'])->name('subscription-requests.reject');
    Route::get('/deposits', [DepositController::class, 'index'])->name('deposits.index');
    Route::get('/deposits/{deposit}', [DepositController::class, 'show'])->name('deposits.show');
    Route::get('/deposits/{deposit}/proof', [DepositController::class, 'proof'])->name('deposits.proof');
    Route::post('/deposits/{deposit}/approve', [DepositController::class, 'approve'])->name('deposits.approve');
    Route::post('/deposits/{deposit}/reject', [DepositController::class, 'reject'])->name('deposits.reject');
    Route::get('/settlements', [SettlementController::class, 'index'])->name('settlements.index');
    Route::get('/settlements/{settlement}', [SettlementController::class, 'show'])->name('settlements.show');
    Route::get('/settlements/{settlement}/receipt', [SettlementController::class, 'receipt'])->name('settlements.receipt');
    Route::post('/settlements/{settlement}/approve', [SettlementController::class, 'approve'])->name('settlements.approve');
    Route::post('/settlements/{settlement}/reject', [SettlementController::class, 'reject'])->name('settlements.reject');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/stations', [ReportController::class, 'stationsStatement'])->name('reports.stations');
    Route::get('/reports/stations/{station}', [ReportController::class, 'stationStatement'])->name('reports.station');
    Route::get('/reports/customers', [ReportController::class, 'customersStatement'])->name('reports.customers');
    Route::get('/reports/customers/{organization}', [ReportController::class, 'customerStatement'])->name('reports.customer');
    Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');
    Route::get('/plans/create', [PlanController::class, 'create'])->name('plans.create');
    Route::post('/plans', [PlanController::class, 'store'])->name('plans.store');
    Route::get('/plans/{plan}/edit', [PlanController::class, 'edit'])->name('plans.edit');
    Route::put('/plans/{plan}', [PlanController::class, 'update'])->name('plans.update');
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{organization}', [CustomerController::class, 'show'])->name('customers.show');
    Route::post('/customers/{organization}/vehicles/{vehicle}/reset-pin', [CustomerController::class, 'resetVehiclePin'])->name('customers.vehicles.reset-pin');
    Route::get('/stations', [StationController::class, 'index'])->name('stations.index');
    Route::post('/stations/{station}/toggle-active', [StationController::class, 'toggleActive'])->name('stations.toggle-active');
    Route::get('/disputes', [DisputeController::class, 'index'])->name('disputes.index');
});

// Customer (Blade only)
Route::middleware('auth')->prefix('customer')->name('customer.')->group(function () {
    Route::get('/', [CustomerDashboard::class, 'index'])->name('dashboard');
    Route::get('/settings', [CustomerSettings::class, 'index'])->name('settings.index');
    Route::put('/settings/vehicles/{vehicle}/fueling-plan', [CustomerSettings::class, 'updateVehicleFuelingPlan'])->name('settings.vehicles.fueling-plan.update');
    Route::get('/reports', [CustomerReport::class, 'index'])->name('reports.index');
    Route::get('/stations', [CustomerStations::class, 'index'])->name('stations.index');
    Route::get('/wallets', [WalletController::class, 'index'])->name('wallets.index');
    Route::post('/wallets/transfer', [WalletController::class, 'transfer'])->name('wallets.transfer');
    Route::post('/wallets/deposit-request', [WalletController::class, 'storeDeposit'])->name('wallets.deposit-request');
    Route::get('vehicles/{vehicle}/card', [VehicleController::class, 'card'])->name('vehicles.card');
    Route::get('vehicles/{vehicle}/statement', [VehicleController::class, 'statement'])->name('vehicles.statement');
    Route::post('vehicles/{vehicle}/reset-pin', [VehicleController::class, 'resetPin'])->name('vehicles.reset-pin');
    Route::resource('vehicles', VehicleController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update']);
});

// Station (Blade only)
Route::middleware('auth')->prefix('station')->name('station.')->group(function () {
    Route::get('/', [StationDashboard::class, 'index'])->name('dashboard');
    Route::get('/shifts', [ShiftController::class, 'index'])->name('shifts.index');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/settlements', [StationSettlement::class, 'index'])->name('settlements.index');
    Route::get('/settlements/create', [StationSettlement::class, 'create'])->name('settlements.create');
    Route::post('/settlements', [StationSettlement::class, 'store'])->name('settlements.store');
    Route::get('/attendants', [StationAttendant::class, 'index'])->name('attendants.index');
    Route::get('/attendants/create', [StationAttendant::class, 'create'])->name('attendants.create');
    Route::post('/attendants', [StationAttendant::class, 'store'])->name('attendants.store');
    Route::post('/attendants/{attendant}/toggle', [StationAttendant::class, 'toggleActive'])->name('attendants.toggle');
    Route::get('/reports', [StationReport::class, 'index'])->name('reports.index');
});

