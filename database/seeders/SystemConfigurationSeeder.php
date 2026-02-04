<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemConfiguration;

class SystemConfigurationSeeder extends Seeder
{
    public function run(): void
    {
        $configurations = [
            [
                'key' => 'generate_records.reinscription_service',
                'label' => 'Servicio de Reinscripción',
                'type' => 'service',
                'description' => 'Selecciona el servicio que se generará automáticamente cuando un alumno debe reinscribirse',
                'group' => 'generate_records',
                'value' => null,
            ],
            [
                'key' => 'generate_records.monthly_service',
                'label' => 'Servicio de Mensualidad',
                'type' => 'service',
                'description' => 'Selecciona el servicio que se generará mensualmente para cobro de mensualidades de alumnos',
                'group' => 'generate_records',
                'value' => null,
            ],

            [
                'key' => 'generate_records.credential_service',
                'label' => 'Servicio de Credencial',
                'type' => 'service',
                'description' => 'Selecciona el servicio para emisión de credenciales de alumnos',
                'group' => 'generate_records',
                'value' => null,
            ],
            [
                'key' => 'generate_records.inscription_service',
                'label' => 'Servicio de Incripción',
                'type' => 'service',
                'description' => 'Selecciona el servicio para incripción de alumnos',
                'group' => 'generate_records',
                'value' => null,
            ],
            [
                'key' => 'generate_records.inscription_tournament_service_school',
                'label' => 'Servicio de Inscripción a Torneo para Escuela Deportiva',
                'type' => 'service',
                'description' => 'Selecciona el servicio para incripción de equipos a torneos desde la escuela deportiva',
                'group' => 'generate_records',
                'value' => null,
            ],
            [
                'key' => 'generate_records.team_fine_service_school',
                'label' => 'Servicio de Multa',
                'type' => 'service',
                'description' => 'Selecciona el servicio para multa por falta a un partido de torneo desde la escuela deportiva',
                'group' => 'generate_records',
                'value' => null,
            ],
            [
                'key' => 'generate_records.field_rentals_half_hour_service_school',
                'label' => 'Servicio de renta de canchas 30 min para escuela deportiva',
                'type' => 'service',
                'description' => 'Selecciona el servicio para renta de cancha duracion de 30 min desde la escuela deportiva',
                'group' => 'generate_records',
                'value' => null,
            ],
            [
                'key' => 'generate_records.field_rentals_one_hour_service_school',
                'label' => 'Servicio de renta de canchas 1 hora para escuela deportiva',
                'type' => 'service',
                'description' => 'Selecciona el servicio para renta de cancha duracion de 1 hora desde la escuela deportiva',
                'group' => 'generate_records',
                'value' => null,
            ],
            [
                'key' => 'generate_records.field_rentals_one_half_hour_service_school',
                'label' => 'Servicio de renta de canchas 1 hora y media para escuela deportiva',
                'type' => 'service',
                'description' => 'Selecciona el servicio para renta de cancha duracion de 1 hora y 30 min desde la escuela deportiva',
                'group' => 'generate_records',
                'value' => null,
            ],
            [
                'key' => 'generate_records.field_rentals_two_hour_service_school',
                'label' => 'Servicio de renta de canchas 2 horas para escuela deportiva',
                'type' => 'service',
                'description' => 'Selecciona el servicio para renta de cancha duracion de 2 horas desde la escuela deportiva',
                'group' => 'generate_records',
                'value' => null,
            ],
            [
                'key' => 'generate_records.team_fine_service_organizer_tournament',
                'label' => 'Servicio de Multa para Organizadora de Torneos',
                'type' => 'service',
                'description' => 'Selecciona el servicio para multa por falta a un partido de torneo desde la organizadora de torneos',
                'group' => 'generate_records_organizer_tournament',
                'value' => null,
            ],
            [
                'key' => 'generate_records.tournament_externo_service_organizer_tournament',
                'label' => 'Servicio de Torneo Externo para Organizadora de Torneos',
                'type' => 'service',
                'description' => 'Selecciona el servicio para torneo externo desde la organizadora de torneos',
                'group' => 'generate_records_organizer_tournament',
                'value' => null,
            ],
            [
                'key' => 'generate_records.inscription_tournament_service_organizer',
                'label' => 'Servicio de Inscripción a Torneo para Organizadora de Torneos',
                'type' => 'service',
                'description' => 'Selecciona el servicio para incripción de equipos a torneos desde la organizadora de torneos',
                'group' => 'generate_records_organizer_tournament',
                'value' => null,
            ],
            [
                'key' => 'generate_records.credential_service_organizer_tournament',
                'label' => 'Servicio de Credencial para Organizadora de Torneos',
                'type' => 'service',
                'description' => 'Selecciona el servicio para emisión de credenciales para jugadores desde la organizadora de torneos',
                'group' => 'generate_records_organizer_tournament',
                'value' => null,
            ],
            [
                'key' => 'generate_records.field_rentals_half_hour_service_organizer_tournament',
                'label' => 'Servicio de renta de canchas 30 min para Organizadora de Torneos',
                'type' => 'service',
                'description' => 'Selecciona el servicio para renta de cancha duracion de 30 min desde la organizadora de torneos',
                'group' => 'generate_records_organizer_tournament',
                'value' => null,
            ],
            [
                'key' => 'generate_records.field_rentals_one_hour_service_organizer_tournament',
                'label' => 'Servicio de renta de canchas 1 hora para Organizadora de Torneos',
                'type' => 'service',
                'description' => 'Selecciona el servicio para renta de cancha duracion de 1 hora desde la organizadora de torneos',
                'group' => 'generate_records_organizer_tournament',
                'value' => null,
            ],
            [
                'key' => 'generate_records.field_rentals_one_half_hour_service_organizer_tournament',
                'label' => 'Servicio de renta de canchas 1 hora y media para Organizadora de Torneos',
                'type' => 'service',
                'description' => 'Selecciona el servicio para renta de cancha duracion de 1 hora y 30 min desde la organizadora de torneos',
                'group' => 'generate_records_organizer_tournament',
                'value' => null,
            ],
            [
                'key' => 'generate_records.field_rentals_two_hour_service_organizer_tournament',
                'label' => 'Servicio de renta de canchas 2 horas para Organizadora de Torneos',
                'type' => 'service',
                'description' => 'Selecciona el servicio para renta de cancha duracion de 2 horas desde la organizadora de torneos',
                'group' => 'generate_records_organizer_tournament',
                'value' => null,
            ],
            [
                'key' => 'generate_records.schedule_service_organizer_tournament',
                'label' => 'Servicio para compra de horario en torneo para Organizadora de Torneos',
                'type' => 'service',
                'description' => 'Selecciona el servicio para compra de horario en torneo desde la organizadora de torneos',
                'group' => 'generate_records_organizer_tournament',
                'value' => null,
            ],
            [
                'key' => 'generate_records.parking_service_organizer_tournament',
                'label' => 'Servicio para compra de estacionamiento en torneo para Organizadora de Torneos',
                'type' => 'service',
                'description' => 'Selecciona el servicio para compra de estacionamiento en torneo desde la organizadora de torneos',
                'group' => 'generate_records_organizer_tournament',
                'value' => null,
            ],
            [
                'key' => 'business.field_start_time',
                'label' => 'Hora de Apertura',
                'type' => 'time',
                'description' => 'Hora en que abren las canchas deportivas',
                'group' => 'business',
                'value' => null,
            ],
            [
                'key' => 'business.field_end_time',
                'label' => 'Hora de Cierre',
                'type' => 'time',
                'description' => 'Hora en que cierran las canchas deportivas (12:00 am para medianoche) si se ingresa hora de cierre posterior a las 12:00 am se toma la hora de ciere las 12 am ',
                'group' => 'business',
                'value' => null,
            ],
            [
                'key' => 'business_type_cix',
                'label' => 'Tipo de Unidad de Negocio CIX',
                'type' => 'business_type',
                'group' => 'business_types',
                'value' =>  null,
                'description' => 'Tipo de negocio para escuela CIX',
            ],
            [
                'key' => 'business_type_cix_player_type',
                'label' => 'Tipo de Jugador para CIX',
                'type' => 'select',
                'group' => 'business_types',
                'value' => 'kids',
                'options' => [
                    'kids' => 'Niños (Kids)',
                    'customers' => 'Clientes Adultos (Customers)'
                ],
                'description' => 'Define qué tipo de jugador puede inscribirse en torneos CIX',
            ],
            [
                'key' => 'business_type_fut7',
                'label' => 'Tipo de Unidad de Negocio FUT 7',
                'type' => 'business_type',
                'group' => 'business_types',
                'value' => null,
                'description' => 'Tipo de negocio para FUT 7',
            ],
            [
                'key' => 'business_type_fut7_player_type',
                'label' => 'Tipo de Jugador para FUT 7',
                'type' => 'select',
                'group' => 'business_types',
                'value' => 'customers',
                'options' => [
                    'kids' => 'Niños (Kids)',
                    'customers' => 'Clientes Adultos (Customers)'
                ],
                'description' => 'Define qué tipo de jugador puede inscribirse en torneos FUT 7',
            ],
            [
                'key' => 'appearance.logo',
                'label' => 'Logo Principal',
                'type' => 'logo',
                'description' => 'Logo que aparece en el sistema',
                'group' => 'appearance',
                'value' => null,
            ],
            [
                'key' => 'appearance.company_name',
                'label' => 'Nombre de la Empresa',
                'type' => 'text',
                'description' => 'Nombre que aparece en reportes y documentos',
                'group' => 'appearance',
                'value' => null,
            ],
            [
                'key' => 'referee_fee.fut11_service_cix',
                'label' => 'Servicio de Arbitraje Fut 11 para CIX',
                'type' => 'service',
                'description' => 'Selecciona el servicio para el cobro de arbitraje en torneos de Fut 11',
                'group' => 'referee_fees',
                'value' => null,
            ],
            [
                'key' => 'referee_fee.fut9_service_cix',
                'label' => 'Servicio de Arbitraje Fut 9 para CIX',
                'type' => 'service',
                'description' => 'Selecciona el servicio para el cobro de arbitraje en torneos de Fut 9',
                'group' => 'referee_fees',
                'value' => null,
            ],
            [
                'key' => 'referee_fee.fut7_service_cix',
                'label' => 'Servicio de Arbitraje Fut 7 para CIX',
                'type' => 'service',
                'description' => 'Selecciona el servicio para el cobro de arbitraje en torneos de Fut 7',
                'group' => 'referee_fees',
                'value' => null,
            ],
            [
                'key' => 'referee_fee.fut7_service',
                'label' => 'Servicio de Arbitraje para FUT7',
                'type' => 'service',
                'description' => 'Selecciona el servicio para el cobro de arbitraje en torneos de Fut 7',
                'group' => 'referee_fees',
                'value' => null,
            ],
        ];

        foreach ($configurations as $config) {
            SystemConfiguration::updateOrCreate(
                ['key' => $config['key']],
                $config
            );
        }

        $this->command->info('Configuraciones del sistema creadas correctamente');
    }
}
