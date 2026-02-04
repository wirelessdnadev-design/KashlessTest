<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            // Usuarios
            ['name' => 'users.create', 'description' => 'Crear usuarios', 'module' => 'users'],
            ['name' => 'users.update', 'description' => 'Modificar usuarios', 'module' => 'users'],
            ['name' => 'users.deactivate', 'description' => 'Desactivar usuarios', 'module' => 'users'],
            // Complejos
            ['name' => 'complexes.create', 'description' => 'Crear complejos', 'module' => 'complexes'],
            ['name' => 'complexes.update', 'description' => 'Modificar complejos', 'module' => 'complexes'],
            ['name' => 'complexes.deactivate', 'description' => 'Desactivar complejos', 'module' => 'complexes'],
            // Unidades de negocio
            ['name' => 'business_units.create', 'description' => 'Crear unidades de negocio', 'module' => 'business_units'],
            ['name' => 'business_units.update', 'description' => 'Modificar unidades de negocio', 'module' => 'business_units'],
            ['name' => 'business_units.deactivate', 'description' => 'Desactivar unidades de negocio', 'module' => 'business_units'],
            // Concesiones
            ['name' => 'concessions.create', 'description' => 'Crear concesiones', 'module' => 'concessions'],
            ['name' => 'concessions.update', 'description' => 'Modificar concesiones', 'module' => 'concessions'],
            ['name' => 'concessions.deactivate', 'description' => 'Desactivar concesiones', 'module' => 'concessions'],
            // product_Categorías
            ['name' => 'product_categories.create', 'description' => 'Crear categorías', 'module' => 'product_categories'],
            ['name' => 'product_categories.update', 'description' => 'Modificar categorías', 'module' => 'product_categories'],
            ['name' => 'product_categories.deactivate', 'description' => 'Desactivar categorías', 'module' => 'product_categories'],
            // Roles
            ['name' => 'roles.create', 'description' => 'Crear roles', 'module' => 'roles'],
            ['name' => 'roles.update', 'description' => 'Modificar roles', 'module' => 'roles'],
            ['name' => 'roles.deactivate', 'description' => 'Desactivar roles', 'module' => 'roles'],
            //productos
            ['name' => 'products.create', 'description' => 'Crear productos', 'module' => 'products'],
            ['name' => 'products.update', 'description' => 'Modificar productos', 'module' => 'products'],
            ['name' => 'products.deactivate', 'description' => 'Desactivar productos', 'module' => 'products'],
            //descuentos
            ['name' => 'discounts.create', 'description' => 'Crear descuentos', 'module' => 'discounts'],
            ['name' => 'discounts.update', 'description' => 'Modificar descuentos', 'module' => 'discounts'],
            ['name' => 'discounts.deactivate', 'description' => 'Desactivar descuentos', 'module' => 'discounts'],
            //product_inventario
            ['name' => 'product_inventory.create', 'description' => 'Crear inventario', 'module' => 'product_inventory'],
            ['name' => 'product_inventory.update', 'description' => ' Modificar inventario', 'module' => 'product_inventory'],
            ['name' => 'product_inventory.deactivate', 'description' => 'Desactivar inventario', 'module' => 'product_inventory'],
            //service_categories
            ['name' => 'service_categories.create', 'description' => 'Crear categorías de servicio', 'module' => 'service_categories'],
            ['name' => 'service_categories.update', 'description' => 'Modificar categorías de servicio', 'module' => 'service_categories'],
            ['name' => 'service_categories.deactivate', 'description' => 'Desactivar categorías de servicio', 'module' => 'service_categories'],
            //services
            ['name' => 'services.create', 'description' => 'Crear servicios', 'module' => 'services'],
            ['name' => 'services.update', 'description' => 'Modificar servicios', 'module' => 'services'],
            ['name' => 'services.deactivate', 'description' => 'Desactivar servicios', 'module' => 'services'],
            //business_types
            ['name' => 'business_types.create', 'description' => 'Crear tipos de negocio', 'module' => 'business_types'],
            ['name' => 'business_types.update', 'description' => 'Modificar tipos de negocio', 'module' => 'business_types'],
            ['name' => 'business_types.deactivate', 'description' => 'Desactivar tipos de negocio', 'module' => 'business_types'],
            //concession_types
            ['name' => 'concession_types.create', 'description' => 'Crear tipos de concesión', 'module' => 'concession_types'],
            ['name' => 'concession_types.update', 'description' => 'Modificar tipos de concesión', 'module' => 'concession_types'],
            ['name' => 'concession_types.deactivate', 'description' => 'Desactivar tipos de concesión', 'module' => 'concession_types'],
            //devices
            ['name' => 'devices.create', 'description' => 'Crear dispositivos', 'module' => 'devices'],
            ['name' => 'devices.update', 'description' => 'Modificar dispositivos', 'module' => 'devices'],
            ['name' => 'devices.deactivate', 'description' => 'Desactivar dispositivos', 'module' => 'devices'],
            //ticket_qrs
            ['name' => 'ticket_qrs.create', 'description' => 'Crear códigos QR de tickets', 'module' => 'ticket_qrs'],
            ['name' => 'ticket_qrs.update', 'description' => 'Modificar códigos QR de tickets', 'module' => 'ticket_qrs'],
            ['name' => 'ticket_qrs.deactivate', 'description' => 'Desactivar códigos QR de tickets', 'module' => 'ticket_qrs'],
            //ticket_messages
            ['name' => 'ticket_messages.create', 'description' => 'Crear mensajes de tickets', 'module' => 'ticket_messages'],
            ['name' => 'ticket_messages.update', 'description' => 'Modificar mensajes de tickets', 'module' => 'ticket_messages'],
            ['name' => 'ticket_messages.deactivate', 'description' => 'Desactivar mensajes de tickets', 'module' => 'ticket_messages'],
            //ticket_policies
            ['name' => 'ticket_policies.create', 'description' => 'Crear políticas de tickets', 'module' => 'ticket_policies'],
            ['name' => 'ticket_policies.update', 'description' => 'Modificar políticas de tickets', 'module' => 'ticket_policies'],
            ['name' => 'ticket_policies.deactivate', 'description' => 'Desactivar políticas de tickets', 'module' => 'ticket_policies'],
            //customers
            ['name' => 'customers.create', 'description' => 'Crear clientes', 'module' => 'customers'],
            ['name' => 'customers.update', 'description' => 'Modificar clientes', 'module' => 'customers'],
            //sports_categories
            ['name' => 'sports_categories.create', 'description' => 'Crear categorías deportivas', 'module' => 'sports_categories'],
            ['name' => 'sports_categories.update', 'description' => 'Modificar categorías deportivas', 'module' => 'sports_categories'],
            ['name' => 'sports_categories.deactivate', 'description' => 'Desactivar categorías deportivas', 'module' => 'sports_categories'],
            //groups
            ['name' => 'groups.create', 'description' => 'Crear grupos', 'module' => 'groups'],
            ['name' => 'groups.update', 'description' => 'Modificar grupos', 'module' => 'groups'],
            ['name' => 'groups.deactivate', 'description' => 'Desactivar grupos', 'module' => 'groups'],
            //kids
            ['name' => 'kids.create', 'description' => 'Crear registros de niños', 'module' => 'kids'],
            ['name' => 'kids.update', 'description' => 'Modificar registros de niños', 'module' => 'kids'],
            ['name' => 'kids.deactivate', 'description' => 'Desactivar registros de niños', 'module' => 'kids'],
            //playing fields
            ['name' => 'playing_fields.create', 'description' => 'Crear cancha de juego', 'module' => 'playing_fields'],
            ['name' => 'playing_fields.update', 'description' => 'Modificar cancha de juego', 'module' => 'playing_fields'],
            ['name' => 'playing_fields.deactivate', 'description' => 'Desactivar cancha de juego', 'module' => 'playing_fields'],
            //trainings
            ['name' => 'trainings.create', 'description' => 'Crear entrenamientos', 'module' => 'trainings'],
            ['name' => 'trainings.update', 'description' => 'Modificar entrenamientos', 'module' => 'trainings'],
            //field_rentals
            ['name' => 'field_rentals.create', 'description' => 'Crear renta de cancha', 'module' => 'field_rentals'],
            ['name' => 'field_rentals.update', 'description' => 'Modificar renta de cancha', 'module' => 'field_rentals'],
            //students_incriptions
            ['name' => 'student_inscriptions.create', 'description' => 'Crear inscripciones de estudiantes', 'module' => 'student_inscriptions'],
            ['name' => 'student_inscriptions.update', 'description' => 'Modificar inscripciones de estudiantes', 'module' => 'student_inscriptions'],
            //students_reincriptions
            ['name' => 'student_reinscriptions.create', 'description' => 'Crear reinscripciones de estudiantes', 'module' => 'student_reinscriptions'],
            ['name' => 'student_reinscriptions.update', 'description' => 'Modificar reinscripciones de estudiantes', 'module' => 'student_reinscriptions'],
            //students_monthlies
            ['name' => 'student_monthlies.create', 'description' => 'Crear mensualidades de estudiantes', 'module' => 'student_monthlies'],
            ['name' => 'student_monthlies.update', 'description' => 'Modificar mensualidades de estudiantes', 'module' => 'student_monthlies'],
            //credentials
            ['name' => 'credentials.create', 'description' => 'Crear credenciales', 'module' => 'credentials'],
            ['name' => 'credentials.update', 'description' => 'Modificar credenciales', 'module' => 'credentials'],
            //tournaments
            ['name' => 'tournaments.create', 'description' => 'Crear torneos', 'module' => 'tournaments'],
            ['name' => 'tournaments.update', 'description' => 'Modificar torneos', 'module' => 'tournaments'],
            //teams
            ['name' => 'teams.create', 'description' => 'Crear equipos', 'module' => 'teams'],
            ['name' => 'teams.update', 'description' => 'Modificar equipos', 'module' => 'teams'],
            ['name' => 'teams.deactivate', 'description' => 'Desactivar equipos', 'module' => 'teams'],
            //tournaments_registrations
            ['name' => 'tournament_registrations.create', 'description' => 'Crear inscripciones a torneos', 'module' => 'tournament_registrations'],
            ['name' => 'tournament_registrations.update', 'description' => 'Modificar inscripciones a torneos', 'module' => 'tournament_registrations'],
            ['name' => 'tournament_registrations.deactivate', 'description' => 'Desactivar inscripciones a torneos', 'module' => 'tournament_registrations'],
            //team_players
            ['name' => 'team_players.create', 'description' => 'Crear jugadores de equipo', 'module' => 'team_players'],
            ['name' => 'team_players.update', 'description' => 'Modificar jugadores de equipo', 'module' => 'team_players'],
            //tournament_matches
            ['name' => 'tournament_matches.create', 'description' => 'Crear partidos de torneo', 'module' => 'tournament_matches'],
            ['name' => 'tournament_matches.update', 'description' => 'Modificar partidos de torneo', 'module' => 'tournament_matches'],
            //system_configurations
            ['name' => 'system_configurations.update', 'description' => 'Modificar configuraciones del sistema', 'module' => 'system_configurations'],
            //notifications_templates
            ['name' => 'notification_templates.create', 'description' => 'Crear plantillas de notificaciones', 'module' => 'notification_templates'],
            ['name' => 'notification_templates.update', 'description' => 'Modificar plantillas de notificaciones', 'module' => 'notification_templates'],
            ['name' => 'notification_templates.deactivate', 'description' => 'Desactivar plantillas de notificaciones', 'module' => 'notification_templates'],
            //notifications_campaigns
            ['name' => 'notification_campaigns.create', 'description' => 'Crear campañas de notificaciones',     'module' => 'notification_campaigns'],
            ['name' => 'notification_campaigns.update', 'description' => 'Modificar campañas de notificaciones', 'module' => 'notification_campaigns'],
            ['name' => 'notification_campaigns.delete', 'description' => 'Eliminar campañas de notificaciones',  'module' => 'notification_campaigns'],
            ['name' => 'notification_campaigns.send',   'description' => 'Enviar campañas de notificaciones',    'module' => 'notification_campaigns'],
            // team_match_referee_fees
            ['name' => 'team_match_referee_fees.create', 'description' => 'Crear arbitraje del partido de un equipo', 'module' => 'team_match_referee_fees'],
            ['name' => 'team_match_referee_fees.update', 'description' => 'Modificar arbitraje del partido de un equipo', 'module' => 'team_match_referee_fees'],
            // reports
            ['name' => 'reports_exports.service_sales', 'description' => 'Generar reporte de servicios vendidos', 'module' => 'reports'],
            ['name' => 'reports_exports.students_payments', 'description' => 'Generar reporte de pagos de estudiantes', 'module' => 'reports'],
            ['name' => 'reports_exports.organizer_tournament_payments', 'description' => 'Generar reporte de pagos de torneos organizados', 'module' => 'reports'],
        ];

        foreach($permissions as $perm) {
            Permission::updateOrCreate(['name' => $perm['name']], $perm);
        }
    }
}
