<?php
/*
|--------------------------------------------------------------------------
| Rutas de gestión de complejos
|--------------------------------------------------------------------------
|
| Rutas agregadas por Ian para el manejo de los complejos:
| - Listado de complejos
| - Crear un nuevo complejo
| - Editar un complejo existente
|
| Además se modificó la ruta raíz ("/") para que redireccione al login:
| Route::get('/', function () { return redirect()->route('login'); });
|
| Livewire Components usados:
| - Index::class
| - Create::class
| - Update::class
|
*/

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Livewire\Complexes\Index;
use App\Livewire\Complexes\Create;
use App\Livewire\BusinessUnit;
use App\Livewire\BusinessType;
use App\Livewire\ServiceCategories;
use App\Livewire\ProductCategories;
use App\Livewire\Users;
use App\Livewire\Roles;
use App\Livewire\TicketQr;
use App\Livewire\TicketMessage;
use App\Livewire\Services;
use App\Livewire\Products;
use App\Livewire\Customers;
use App\Livewire\SportsCategories;
use App\Livewire\Groups;
use App\Livewire\Kids;
use App\Livewire\StudentsReinscriptions;
use App\Livewire\StudentsMonthlies;
use App\Livewire\StudentsCredentials;
use App\Livewire\StudentsGenerateRecords;
use App\Livewire\PlayingFields;
use App\Livewire\Trainings;
use App\Livewire\FieldRentals;
use App\Livewire\SystemConfigurations;
use App\Livewire\Tournaments;
use App\Livewire\Teams;
use App\Livewire\PlayersCredentials;
use App\Livewire\TournamentRegistrations;
use App\Livewire\StudentsInscriptions;
use App\Livewire\Concessions;
use App\Livewire\ConcessionsType;
use App\Livewire\Calendars;
use App\Livewire\TournamentMatches;
use App\Livewire\NotificationTemplates;
use App\Livewire\NotificationCampaigns;
use App\Livewire\TeamMatchRefereeFees;
use App\Http\Controllers\ReportController;
use App\Livewire\TeamFines;
use App\Livewire\Director;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::get('/complexes', Index::class)
    ->middleware(['auth'])
    ->name('complexes.index');

Route::get('/complexes/create', Create::class)
    ->middleware(['auth'])
    ->name('complexes.create');

Route::get('/complexes/{complex:id}/update', App\Livewire\Complexes\Update::class)
    ->middleware(['auth'])
    ->name('complexes.update');


/**
 * Rutas para Tipos de Negocio
 * ----------------------------------------------------------
 * Listado, creación y edición de Tipos de Negocio
 * Livewire Components usados:
 * - App\Livewire\BusinessType\Index
 * - App\Livewire\BusinessType\Create
 * - App\Livewire\BusinessType\Edit
 * @author Julio Flores
 * @since 2025-10-13
 */
Route::get('/business-type', BusinessType\Index::class)
    ->middleware(['auth'])
    ->name('business-type.index');
Route::get('/business-type/create', BusinessType\Create::class)
    ->middleware(['auth'])
    ->name('business-type.create');
Route::get('/business-type/{id}/edit', BusinessType\Edit::class)
    ->middleware(['auth'])
    ->name('business-type.edit');
/**
 * Rutas para Unidades de Negocio
 * ----------------------------------------------------------
 * Listado, creación y edición de Unidades de Negocio
 * Livewire Components usados:
 * - App\Livewire\BusinessUnits\Index
 * - App\Livewire\BusinessUnits\Create
 * - App\Livewire\BusinessUnits\Edit
 * @author Julio Flores
 * @since 2025-10-13
 */
Route::get('/business-unit', BusinessUnit\Index::class)
    ->middleware(['auth'])
    ->name('business-unit.index');
Route::get('/business-unit/create', BusinessUnit\Create::class)
    ->middleware(['auth'])
    ->name('business-unit.create');
Route::get('/business-unit/{businessUnit}/edit', BusinessUnit\Edit::class)
    ->middleware(['auth'])
    ->name('business-unit.edit');

/**
 * Rutas para categorias de servicio
 * ----------------------------------------------------------
 * Listado, creación y edición de Categorías de Servicio
 * Livewire Components usados:
 * - App\Livewire\ServiceCategories\Index
 * - App\Livewire\ServiceCategories\Create
 * - App\Livewire\ServiceCategories\Edit
 * @author Ian Labrada
 * @since 2025-10-17
 */

Route::get('/service-categories', ServiceCategories\Index::class)
    ->middleware(['auth'])
    ->name('service-categories.index');

Route::get('/service-categories/create', ServiceCategories\Create::class)
    ->middleware(['auth'])
    ->name('service-categories.create');

Route::get('/service-categories/{category}/', ServiceCategories\Edit::class)
    ->middleware(['auth'])
    ->name('service-categories.edit');

/**
 * Rutas para categorias de producto
 * ----------------------------------------------------------
 * Listado, creación y edición de Categorías de Producto
 * Livewire Components usados:
 * - App\Livewire\ProductCategories\Index
 * - App\Livewire\ProductCategories\Create
 * - App\Livewire\ProductCategories\Edit
 * @author Ian Labrada
 * @since 2025-10-17
 */

Route::get('/product-categories', ProductCategories\Index::class)
    ->middleware(['auth'])
    ->name('product-categories.index');

Route::get('product-categories/create', ProductCategories\Create::class)
    ->middleware(['auth'])
    ->name('product-categories.create');

Route::get('/product-categories/{category}/', ProductCategories\Edit::class)
    ->middleware(['auth'])
    ->name('product-categories.edit');

/**
 * Rutas para usuarios
 * ----------------------------------------------------------
 * Listado, creación y edición de usuarios
 * Livewire Components usados:
 * - App\Livewire\Users\Index
 * - App\Livewire\Users\Create
 * - App\Livewire\Users\Edit
 * @author Ian Labrada
 * @since 2025-10-17
 */

Route::get('/users', Users\Index::class)
    ->middleware(['auth'])
    ->name('users.index');

Route::get('/users/create', Users\Create::class)
    ->middleware(['auth'])
    ->name('users.create');

Route::get('/users/{user}/edit', Users\Edit::class)
    ->middleware(['auth'])
    ->name('users.edit');

/**
 * Rutas para roles
 * ----------------------------------------------------------
 * Listado, creación y edición de roles
 * Livewire Components usados:
 * - App\Livewire\Roles\Index
 * - App\Livewire\Roles\Create
 * - App\Livewire\Roles\Edit
 * @author Ian Labrada
 * @since 2025-10-17
 */

Route::get('/roles', Roles\Index::class)
    ->middleware(['auth'])
    ->name('roles.index');

Route::get('/roles/create', Roles\Create::class)
    ->middleware(['auth'])
    ->name('roles.create');

Route::get('/roles/{role}/edit', Roles\Edit::class)
    ->middleware(['auth'])
    ->name('roles.edit');

/**
 * Rutas para QR de tickets
 *  ----------------------------------------------------------
 * Listado, creación y edición de QR de tickets
 * Livewire Components usados:
 * - App\Livewire\TicketQr\Index
 * - App\Livewire\TicketQr\Create
 * - App\Livewire\TicketQr\Edit
 * @author Julio Flores
 * @since 2025-10-20
 */
Route::get('ticket-qr', TicketQr\Index::class)
    ->middleware(['auth'])
    ->name('ticket-qr.index');
Route::get('/ticket-qr/create', TicketQr\Create::class)
    ->middleware(['auth'])
    ->name('ticket-qr.create');
Route::get('/ticket-qr/{ticketQr}/edit', TicketQr\Edit::class)
    ->middleware(['auth'])
    ->name('ticket-qr.edit');

/**
 * Rutas para mensajes de tickets
 *  ----------------------------------------------------------
 * Listado, creación y edición de mensajes de tickets
 * Livewire Components usados:
 * - App\Livewire\TicketMessage\Index
 * - App\Livewire\TicketMessage\Create
 * - App\Livewire\TicketMessage\Edit
 * @author Julio Flores
 * @since 2025-10-20
 */
Route::get('ticket-message', TicketMessage\Index::class)
    ->middleware(['auth'])
    ->name('ticket-message.index');
Route::get('/ticket-message/create', TicketMessage\Create::class)
    ->middleware(['auth'])
    ->name('ticket-message.create');
Route::get('/ticket-message/{ticketMessage}/edit', TicketMessage\Edit::class)
    ->middleware(['auth'])
    ->name('ticket-message.edit');

/**
 * Rutas para servicios
 * ----------------------------------------------------------
 * Listado, creación y edición de servicios
 * Livewire Components usados:
 * - App\Livewire\Services\Index
 * - App\Livewire\Services\Create
 * - App\Livewire\Services\Edit
 * @author Ian Labrada
 * @since 2025-10-30
 */

Route::get('/services', Services\Index::class)
    ->middleware(['auth'])
    ->name('services.index');

Route::get('/services/create', Services\Create::class)
    ->middleware(['auth'])
    ->name('services.create');

Route::get('/services/{service}/edit', Services\Edit::class)
    ->middleware(['auth'])
    ->name('services.edit');

/**
 * Rutas para productos
 * Listado, creacion y edicion de servicios
 * Livewire Componentes usados:
 * - App\Livewire\Products\Index
 * - App\Livewire\Products\Create
 * - App\Livewire\Products\Edit
 * @author Ian Labrada
 * @since 2025-11-04
 */

Route::get('/products',Products\Index::class)
    ->middleware(['auth'])
    ->name('products.index');

Route::get('/products/create', Products\Create::class)
    ->middleware(['auth'])
    ->name('products.create');

Route::get('/products/{product}/edit',Products\Edit::class)
    ->middleware(['auth'])
    ->name('products.edit');

/**
 * Rutas para clientes
 * Listado, creacion y edicion de clientes
 * Livewire Componentes usados:
 * - App\Livewire\Customers\Index
 * - App\Livewire\Customers\Create
 * - App\Livewire\Customers\Edit
 * - App\Livewire\Customers\Show
 * @author Ian Labrada
 * @since 2025-12-02
 */

Route::get('/customers',Customers\Index::class)
    ->middleware(['auth'])
    ->name('customers.index');

Route::get('/customers/create', Customers\Create::class)
    ->middleware(['auth'])
    ->name('customers.create');

Route::get('/customers/{customer}/edit',Customers\Edit::class)
    ->middleware(['auth'])
    ->name('customers.edit');

Route::get('customers/{customer}/show', Customers\Show::class)
    ->middleware(['auth'])
    ->name('customers.show');

/**
 * Rutas de categorias deportivas
 * @author Ian Labrada
 * @version 1.0.0
 * @since 2024-03-12
 * Livewire Components usados:
 * - App\Livewire\SportsCategories\Index
 * - App\Livewire\SportsCategories\Create
 * - App\Livewire\SportsCategories\Edit
 */

Route::get('/sports-categories', SportsCategories\Index::class)
    ->middleware(['auth'])
    ->name('sports-categories.index');

Route::get('/sports-categories/create', SportsCategories\Create::class)
    ->middleware(['auth'])
    ->name('sports-categories.create');

Route::get('/sports-categories/{category}/edit', SportsCategories\Edit::class)
    ->middleware(['auth'])
    ->name('sports-categories.edit');

/**
 * Rutas de grupos
 * @author Ian Labrada
 * @version 1.0.0
 * @since 2024-03-12
 * Livewire Components usados:
 * - App\Livewire\Groups\Index
 * - App\Livewire\Groups\Create
 * - App\Livewire\Groups\Edit
 */

Route::get('/groups', Groups\Index::class)
    ->middleware(['auth'])
    ->name('groups.index');

Route::get('/groups/create', Groups\Create::class)
    ->middleware(['auth'])
    ->name('groups.create');

Route::get('/groups/{group}/edit', Groups\Edit::class)
    ->middleware(['auth'])
    ->name('groups.edit');

/** Rutas ninos
 * @author Ian Labrada
 * @version 1.0.0
 * @since 2024-04-12
 * Livewire Components usados:
 * - App\Livewire\Kids\Index
 * - App\Livewire\Kids\Create
 * - App\Livewire\Kids\Edit
 * - App\Livewire\Kids\Show
 */

Route::get('/kids', Kids\Index::class)
    ->middleware(['auth'])
    ->name('kids.index');

Route::get('/kids/create', Kids\Create::class)
    ->middleware(['auth'])
    ->name('kids.create');

Route::get('/kids/{kid}/edit', Kids\Edit::class)
    ->middleware(['auth'])
    ->name('kids.edit');

Route::get('Kids/{kid}/show', Kids\Show::class)
    ->middleware(['auth'])
    ->name('kids.show');

/**
 * Rutas de generación masiva de registros de alumnos
 * @author Ian Labrada
 * @version 1.0.0
 * @since 2025-12-09
 * Livewire Components usados:
 * - App\Livewire\StudentsGenerateRecords\GenerateRecords
 */

Route::get('/students-generate-records/generate-records', StudentsGenerateRecords\GenerateRecords::class)
    ->name('students-generate-records.generate-records');

/**
 * Rutas de reincripciones de alumnos
 * @author Ian Labrada
 * @version 1.0.0
 * @since 2025-12-09
 * Livewire Components usados:
 * - App\Livewire\StudentsReinscriptions\Index
 */

Route::get('/students-reinscriptions',  StudentsReinscriptions\Index::class)
    ->middleware(['auth'])
    ->name('students-reinscriptions.index');

/**
 * Rutas de mensualidades de alumnos
 * @author Ian Labrada
 * @version 1.0.0
 * @since 2025-12-09
 * Livewire Components usados:
 * - App\Livewire\StudentsMonthlies\Index
 */

Route::get('/students-monthlies',  StudentsMonthlies\Index::class)
    ->middleware(['auth'])
    ->name('students-monthlies.index');

/**
 * Rutas de credenciales de kids
 * @author Ian Labrada
 * @version 1.0.0
 * @since 2025-12-09
 * Livewire Components usados:
 * - App\Livewire\StudentsCredentials\Index
 */

Route::get('/students-credentials',  StudentsCredentials\Index::class)
    ->middleware(['auth'])
    ->name('students-credentials.index');

/**
 *  Rutas de entrenamientos
 *  @author Ian Labrada
 *  @version 1.0.0
 *  @since 2025-12-10
 *  Livewire Components usados:
 *  - App\Livewire\Trainings\Index
 *  - App\Livewire\Trainings\Create
 *  - App\Livewire\Trainings\Edit
 */

Route ::get('/trainings', Trainings\Index::class)
    ->middleware(['auth'])
    ->name('trainings.index');

Route ::get('/trainings/create', Trainings\Create::class)
    ->middleware(['auth'])
    ->name('trainings.create');

Route ::get('/trainings/{training}/edit', Trainings\Edit::class)
    ->middleware(['auth'])
    ->name('trainings.edit');

/**
 * Rutas para rentas de canchas
 * @author Ian Labrada
 * @version 1.0.0
 * @since 2025-12-11
 * Livewire Components usados:
 * - App\Livewire\FieldRentals\Index
 * - App\Livewire\FieldRentals\Create
 * - App\Livewire\FieldRentals\Edit
 */

Route ::get('/field-rentals', FieldRentals\Index::class)
    ->middleware(['auth'])
    ->name('field-rentals.index');

Route ::get('/field-rentals/create', FieldRentals\Create::class)
    ->middleware(['auth'])
    ->name('field-rentals.create');

Route ::get('/field-rentals/{rental}/edit', FieldRentals\Edit::class)
    ->middleware(['auth'])
    ->name('field-rentals.edit');

/** Rutas para configuraciones del sistema
 * @author Ian Labrada
 * @version 1.0.0
 * @since 2025-12-12
 * Livewire Components usados:
 * - App\Livewire\SystemConfigurations\Index
 */

Route ::get('/system-configurations', SystemConfigurations\Index::class)
    ->middleware(['auth'])
    ->name('system-configurations.index');


/**
 * Rutas de torneos
 * @author Ian Labrada
 * @version 1.0.0
 * @since 2025-12-16
 * Livewire Components usados:
 * - App\Livewire\Tournaments\Index
 * - App\Livewire\Tournaments\Create
 * - App\Livewire\Tournaments\Edit
 */

Route::get('/tournaments',  Tournaments\Index::class)
    ->middleware(['auth'])
    ->name('tournaments.index');

Route::get('/tournaments/create', Tournaments\Create::class)
    ->middleware(['auth'])
    ->name('tournaments.create');

Route::get('/tournaments/{tournament}/edit', Tournaments\Edit::class)
    ->middleware(['auth'])
    ->name('tournaments.edit');

/**
 *  Rutas de incripcion de equipos a torneos
 *  @author Ian Labrada
 *  @version 1.0.0
 *  @since 2024-12-18
 *  Livewire Components usados:
 *  - App\Livewire\TournamentRegistrations\Index
 *  - App\Livewire\TournamentRegistrations\Create
 *  - App\Livewire\TournamentRegistrations\Edit
 */

Route::get('/tournament-registrations',  TournamentRegistrations\Index::class)
    ->middleware(['auth'])
    ->name('tournament-registrations.index');

Route::get('/tournament-registrations/create', TournamentRegistrations\Create::class)
    ->middleware(['auth'])
    ->name('tournament-registrations.create');

Route::get('/tournament-registrations/{registration}/edit', TournamentRegistrations\Edit::class)
    ->middleware(['auth'])
    ->name('tournament-registrations.edit');

/**
 * Rutas de alumno incripcion
 * @author Ian Labrada
 * @version 1.0.0
 * @since 2024-12-22
 * Livewire Components usados:
 * - App\Livewire\StudentInscriptions\Index
 * - App\Livewire\StudentInscriptions\Create
 */

Route::get('/students-inscriptions', StudentsInscriptions\Index::class)
    ->middleware(['auth'])
    ->name('students-inscriptions.index');

Route::get('/students-inscriptions/create', StudentsInscriptions\Create::class)
    ->middleware(['auth'])
    ->name('students-inscriptions.create');

Route::get('/calendars', Calendars\Index::class)
    ->name('calendars.index');

/**
 * Rutas para plantillas de notificaciones
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-30
 * Livewire Components usados:
 * - App\Livewire\NotificationTemplates\Index
 * - App\Livewire\NotificationTemplates\Create
 * - App\Livewire\NotificationTemplates\Edit
 */

Route::get('notification-templates/', NotificationTemplates\Index::class)
    ->middleware(['auth'])
    ->name('notification-templates.index');
Route::get('notification-templates/create', NotificationTemplates\Create::class)
    ->middleware(['auth'])
    ->name('notification-templates.create');
Route::get('notification-templates/{template}/edit', NotificationTemplates\Edit::class)
    ->middleware(['auth'])
    ->name('notification-templates.edit');

/**
 * Rutas para campañas de notificaciones
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-30
 * Livewire Components usados:
 * - App\Livewire\NotificationCampaigns\Index
 * - App\Livewire\NotificationCampaigns\Create
 * - App\Livewire\NotificationCampaigns\Edit
 * - App\Livewire\NotificationCampaigns\Show
 */

Route::get('notification-campaigns/', NotificationCampaigns\Index::class)
    ->middleware(['auth'])
    ->name('notification-campaigns.index');
Route::get('notification-campaigns/create', NotificationCampaigns\Create::class)
    ->middleware(['auth'])
    ->name('notification-campaigns.create');
Route::get('notification-campaigns/{campaign}/edit', NotificationCampaigns\Edit::class)
    ->middleware(['auth'])
    ->name('notification-campaigns.edit');
Route::get('notification-campaigns/{campaign}/show', NotificationCampaigns\Show::class)
    ->middleware(['auth'])
    ->name('notification-campaigns.show');

/**
 * Rutas para reportes
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-09
 */

/**
 * Agregando exportación de reportes de pagos (Escuela deportiva)
 * @date 2026-01-13
 * @author Ian Labrada
 * @version 1.0.1
 */

Route::middleware(['auth'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/service-sales/export', [ReportController::class, 'exportServiceSales'])
        ->name('reports.service-sales.export');
    Route::post('/reports/students-payments/export', [ReportController::class, 'exportStudentsPayments'])
        ->name('reports.students-payments.export');
    Route::post('/reports/organizer-tournament-payments/export', [ReportController::class, 'exportOrganizerTournamentPayments'])
        ->name('reports.organizer-tournament.export');
});

/**
 * Rutas para el Dashboard del Director
 *
 * @author Ian Labrada
 * @version 1.0.0
 * @since 2026-01-27
 */

Route::get('/director/dashboard', Director\Dashboard::class)
    ->middleware(['auth'])
    ->name('director.dashboard');

Route::get('/director/complex/{complexId}', Director\ComplexDetail::class)
    ->middleware(['auth'])
    ->name('director.complex-detail');

Route::get('/director/kpis/unit/{complexId}/{unitId}', Director\Kpis::class)
    ->middleware(['auth'])
    ->name('director.kpis.unit');

Route::get('/director/kpis/concession/{complexId}/{concessionId}', Director\Kpis::class)
    ->middleware(['auth'])
    ->name('director.kpis.concession');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

/**
 * Rutas para Canchas
 * @author Julio Flores
 * @version 1.0.0
 * @since 8/12/2025
 */
Route::get('/playing-fields',  PlayingFields\Index::class)->middleware(['auth'])->name('playing-fields.index');
Route::get('/playing-fields/create', PlayingFields\Create::class)->middleware(['auth'])->name('playing-fields.create');
Route::get('/playing-fields/{field}/edit', PlayingFields\Edit::class)->middleware(['auth'])->name('playing-fields.edit');

/**
 * Rutas para Equipos
 * @author Julio Flores
 * @version 1.0.0
 * @since 17/12/2025
 */
Route::get('/teams',  Teams\Index::class)->middleware(['auth'])->name('teams.index');
Route::get('/teams/create',  Teams\Create::class)->middleware(['auth'])->name('teams.create');
Route::get('/teams/{team}/edit',  Teams\Edit::class)->middleware(['auth'])->name('teams.edit');
Route::get('/team/{team}/manage-players',  Teams\ManagePlayers::class)->middleware(['auth'])->name('teams.manage-players');

/**
* Rutas para partidos de torneos
* @author Julio Flores
* @version 1.0.0
* @since 29/12/2025
*/
Route::get('/tournament/{tournament}/matches', TournamentMatches\Index::class)->name('tournament-matches.index');
Route::get('/tournament/{tournament}/matches/create', TournamentMatches\Create::class)->name('tournament-matches.create');
Route::get('/tournament/{tournament}/match/{match}/edit', TournamentMatches\Edit::class)->name('tournament-matches.edit');

/**
 * Rutas arbitrajes de partidos de torneos
 * @author Julio Flores
 * @version 1.0.0
 * @since 12-02-2026
 */
Route::get('/team-match-referee-fees', TeamMatchRefereeFees\Index::class)->middleware(['auth'])->name('team-match-referee-fees.index');

/**
 * Rutas para multas de equipos en partidos de torneos
 * @author Julio Flores
 * @version 1.0.0
 * @since 17/01/2026
 */
Route::get('/team-fines', TeamFines\Index::class)->middleware(['auth'])->name('team-fines.index');

/** Rutas para Credenciales de jugadores adultos
 * @author Julio Flores
 * @version 1.0.0
 * @since 17/12/2025
 */
Route::get('/players-credentials',  PlayersCredentials\Index::class)->middleware(['auth'])->name('players-credentials.index');
/**
 * Rutas Concesión y tipo concesión
 * @author Eduardo Galindo
 * @version 1.0.0
 */
Route::get('/concessions',  Concessions\Index::class)
    ->middleware(['auth', 'verified'])
    ->name('concessions.index');

Route::get('/concessions/create', Concessions\Create::class)
    ->middleware(['auth', 'verified'])
    ->name('concessions.create');

Route::get('/concessions/{concession}/edit', Concessions\Edit::class)
    ->middleware(['auth', 'verified'])
    ->name('concessions.edit');

Route::get('/concessionsType',  ConcessionsType\Index::class)
    ->middleware(['auth', 'verified'])
    ->name('concessions-type.index');
Route::get('/concessionsType/create', ConcessionsType\Create::class)
    ->middleware(['auth', 'verified'])
    ->name('concessions-type.create');
Route::get('/concessionsType/{concessionType}/edit', ConcessionsType\Edit::class)
    ->middleware(['auth', 'verified'])
    ->name('concessions-type.edit');

require __DIR__.'/auth.php';
