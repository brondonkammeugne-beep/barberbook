<?php

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CoiffeurController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ChatController;

// Page d'accueil publique - Simplifiée pour éviter les erreurs
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Chat intelligent
Route::post('/chat/message', [ChatController::class, 'sendMessage'])->name('chat.message');

// Liste des services — accessible à tous les connectés
Route::get('/services', [ServiceController::class, 'index'])->name('services.index')->middleware('auth');

// --- ROUTES POUR TOUS LES UTILISATEURS CONNECTÉS ---
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard Client : Ne voit que SES rendez-vous
    Route::get('/dashboard', function () {
        $appointments = Appointment::where('user_id', auth()->id())
            ->with('service')
            ->orderBy('appointment_time', 'asc')
            ->get();
        return view('dashboard', compact('appointments'));
    })->name('dashboard');

    // Actions Client (Prendre RDV, Voir historique, Annuler)
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::get('/appointments/available-slots', [AppointmentController::class, 'getAvailableSlots'])->name('appointments.slots');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/reviews', [\App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unreadCount');
    Route::get('/notifications/recent', [NotificationController::class, 'getRecentNotifications'])->name('notifications.recent');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // --- ROUTES RÉSERVÉES À L'ADMIN (BARBERBOOK OWNER) ---
    // On ajoute le middleware 'admin' que nous avons créé ensemble
    Route::middleware(['admin'])->group(function () {
        // Tableau de bord admin avec statistiques
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin/dashboard/revenue-chart', [AdminDashboardController::class, 'getRevenueChart'])->name('admin.dashboard.revenue-chart');
        Route::get('/admin/dashboard/appointments-status', [AdminDashboardController::class, 'getAppointmentsByStatus'])->name('admin.dashboard.appointments-status');
        
        // Gestion des rendez-vous
        Route::get('/admin/appointments/calendar/events', [AppointmentController::class, 'getCalendarEvents'])->name('admin.appointments.events');
        Route::match(['POST','PATCH'], '/admin/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('admin.appointments.updateStatus');

        // Gestion des clients/utilisateurs (réservé à l'admin)
        Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

        // Gestion de l'équipe (Coiffeurs)
        Route::resource('admin/coiffeurs', CoiffeurController::class, ['as' => 'admin'])->except(['show']);

        // CRUD Services (réservé à l'admin)
        Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
        Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
    });
});

require __DIR__ . '/auth.php';

// Route de test simple
Route::get('/test', function () {
    return response()->json([
        'message' => 'Laravel is working!',
        'timestamp' => now(),
        'php_version' => PHP_VERSION,
        'laravel_version' => app()->version()
    ]);
});

// Route de test HTML simple
Route::get('/simple', function () {
    return '<h1>Simple Test Page</h1><p>If you see this, Laravel is working!</p><a href="/">Back to Home</a>';
});