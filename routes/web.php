<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\ServicesController;
use App\Http\Controllers\Public\PortfolioController;
use App\Http\Controllers\Public\BlogController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\QuoteController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\ChatController;
use App\Http\Controllers\Public\TeamController;
use App\Http\Controllers\Client\DashboardController as ClientDashboard;
use App\Http\Controllers\Client\ProjectController as ClientProject;
use App\Http\Controllers\Client\MessageController as ClientMessage;
use App\Http\Controllers\Client\DocumentController as ClientDocument;
use App\Http\Controllers\Client\InvoiceController as ClientInvoice;
use App\Http\Controllers\Client\ProfileController as ClientProfile;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ClientController as AdminClient;
use App\Http\Controllers\Admin\ProjectController as AdminProject;
use App\Http\Controllers\Admin\MessageController as AdminMessage;
use App\Http\Controllers\Admin\QuoteController as AdminQuote;
use App\Http\Controllers\Admin\InvoiceController as AdminInvoice;
use App\Http\Controllers\Admin\BlogController as AdminBlog;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogCommentController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolio;
use App\Http\Controllers\Admin\ServiceController as AdminService;
use App\Http\Controllers\Admin\TeamController as AdminTeam;
use App\Http\Controllers\Admin\SettingController as AdminSetting;
use App\Http\Controllers\Admin\NotificationController as AdminNotification;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessage;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\MessageAttachmentController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/team/{member:slug}', [TeamController::class, 'show'])->name('team.show');
Route::get('/services', [ServicesController::class, 'index'])->name('services');
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio');
Route::get('/portfolio/{id}', [PortfolioController::class, 'show'])->name('portfolio.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/feed', [SitemapController::class, 'feed'])->name('blog.feed');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{slug}/comment', [BlogController::class, 'comment'])
    ->middleware(['throttle:5,1', 'honeypot'])->name('blog.comment');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware(['throttle:5,1', 'honeypot'])->name('contact.store');
Route::get('/quote', [QuoteController::class, 'index'])->name('quote');
Route::post('/quote', [QuoteController::class, 'store'])
    ->middleware(['throttle:5,1', 'honeypot'])->name('quote.store');
Route::post('/chat', [ChatController::class, 'send'])
    ->middleware('throttle:15,1')->name('chat.send');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Breeze Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

// Role-aware landing route used by the auth controllers' redirects
Route::get('/home', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('client.dashboard');
})->middleware('auth')->name('dashboard');

// Chat attachments are private; only the two participants may download them
Route::get('/messages/{message}/attachment', MessageAttachmentController::class)
    ->middleware(['auth', 'verified'])
    ->name('messages.attachment');

/*
|--------------------------------------------------------------------------
| Client Dashboard Routes
|--------------------------------------------------------------------------
*/
Route::prefix('dashboard')
    ->middleware(['auth', 'verified', 'role:client'])
    ->name('client.')
    ->group(function () {
        Route::get('/', [ClientDashboard::class, 'index'])->name('dashboard');

        Route::get('/projects', [ClientProject::class, 'index'])->name('projects.index');
        Route::get('/projects/{project}', [ClientProject::class, 'show'])->name('projects.show');

        Route::get('/messages', [ClientMessage::class, 'index'])->name('messages.index');
        Route::post('/messages', [ClientMessage::class, 'store'])->name('messages.store');
        Route::post('/messages/mark-read', [ClientMessage::class, 'markRead'])->name('messages.markRead');

        Route::get('/documents', [ClientDocument::class, 'index'])->name('documents.index');
        Route::post('/documents', [ClientDocument::class, 'store'])->name('documents.store');
        Route::get('/documents/{document}/download', [ClientDocument::class, 'download'])->name('documents.download');
        Route::delete('/documents/{document}', [ClientDocument::class, 'destroy'])->name('documents.destroy');

        Route::get('/invoices', [ClientInvoice::class, 'index'])->name('invoices.index');
        Route::get('/invoices/{invoice}', [ClientInvoice::class, 'show'])->name('invoices.show');
        Route::get('/invoices/{invoice}/pdf', [ClientInvoice::class, 'downloadPdf'])->name('invoices.pdf');
        Route::post('/invoices/{invoice}/pay', [ClientInvoice::class, 'pay'])->name('invoices.pay');

        Route::get('/profile', [ClientProfile::class, 'index'])->name('profile.index');
        Route::put('/profile', [ClientProfile::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ClientProfile::class, 'updatePassword'])->name('profile.password');
        Route::post('/profile/photo', [ClientProfile::class, 'uploadPhoto'])->name('profile.photo');

        Route::get('/notifications', [ClientDashboard::class, 'notifications'])->name('notifications');
        Route::post('/notifications/{id}/read', [ClientDashboard::class, 'markNotificationRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [ClientDashboard::class, 'markAllRead'])->name('notifications.readAll');
    });

/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');

        Route::resource('clients', AdminClient::class);
        Route::put('/clients/{client}/toggle-active', [AdminClient::class, 'toggleActive'])->name('clients.toggleActive');

        Route::resource('projects', AdminProject::class);
        Route::post('/projects/{project}/milestone', [AdminProject::class, 'addMilestone'])->name('projects.milestone');
        Route::put('/projects/{project}/milestone/{milestone}', [AdminProject::class, 'updateMilestone'])->name('projects.milestone.update');
        Route::delete('/projects/{project}/milestone/{milestone}', [AdminProject::class, 'deleteMilestone'])->name('projects.milestone.delete');
        Route::post('/projects/{project}/activity', [AdminProject::class, 'addActivity'])->name('projects.activity');
        Route::post('/projects/{project}/file', [AdminProject::class, 'uploadFile'])->name('projects.file');
        Route::get('/documents/{document}/download', [AdminProject::class, 'downloadFile'])->name('documents.download');

        Route::get('/messages', [AdminMessage::class, 'index'])->name('messages.index');
        Route::get('/messages/{userId}', [AdminMessage::class, 'show'])->name('messages.show');
        Route::post('/messages', [AdminMessage::class, 'store'])->name('messages.store');
        Route::post('/messages/mark-read', [AdminMessage::class, 'markRead'])->name('messages.markRead');

        Route::resource('quotes', AdminQuote::class)->only(['index', 'show', 'destroy']);
        Route::put('/quotes/{quote}/status', [AdminQuote::class, 'updateStatus'])->name('quotes.status');
        Route::post('/quotes/{quote}/convert', [AdminQuote::class, 'convert'])->name('quotes.convert');
        Route::post('/quotes/{quote}/reply', [AdminQuote::class, 'reply'])->name('quotes.reply');

        Route::resource('contact-messages', AdminContactMessage::class)->only(['index', 'show', 'destroy']);
        Route::put('/contact-messages/{contact_message}/unread', [AdminContactMessage::class, 'markUnread'])->name('contact-messages.unread');

        Route::resource('invoices', AdminInvoice::class);
        Route::put('/invoices/{invoice}/mark-paid', [AdminInvoice::class, 'markPaid'])->name('invoices.markPaid');
        Route::get('/invoices/{invoice}/pdf', [AdminInvoice::class, 'downloadPdf'])->name('invoices.pdf');
        Route::post('/invoices/{invoice}/send', [AdminInvoice::class, 'sendToClient'])->name('invoices.send');

        Route::resource('blog', AdminBlog::class)->except(['show']);
        Route::resource('blog-categories', BlogCategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('/blog-comments', [BlogCommentController::class, 'index'])->name('blog-comments.index');
        Route::put('/blog-comments/{comment}/approve', [BlogCommentController::class, 'approve'])->name('blog-comments.approve');
        Route::put('/blog-comments/{comment}/unapprove', [BlogCommentController::class, 'unapprove'])->name('blog-comments.unapprove');
        Route::delete('/blog-comments/{comment}', [BlogCommentController::class, 'destroy'])->name('blog-comments.destroy');

        Route::resource('portfolio', AdminPortfolio::class)->except(['show']);

        Route::resource('services', AdminService::class)->except(['show']);
        Route::put('/services/{service}/toggle', [AdminService::class, 'toggle'])->name('services.toggle');

        Route::resource('team', AdminTeam::class)->except(['show']);

        Route::get('/settings', [AdminSetting::class, 'index'])->name('settings.index');
        Route::put('/settings', [AdminSetting::class, 'update'])->name('settings.update');
        Route::put('/settings/maintenance', [AdminSetting::class, 'toggleMaintenance'])->name('settings.maintenance');

        Route::get('/notifications', [AdminNotification::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{id}/read', [AdminNotification::class, 'markRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [AdminNotification::class, 'markAllRead'])->name('notifications.readAll');
    });

/*
|--------------------------------------------------------------------------
| M-Pesa Callback (public — Safaricom server posts here)
|--------------------------------------------------------------------------
*/
Route::post('/api/mpesa/callback', [MpesaController::class, 'callback'])
    ->name('mpesa.callback');
