<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kid;
use App\Models\KidMedicalInfo;
use App\Models\KidDocument;
use App\Models\Customer;
use App\Models\Complex;
use App\Models\BusinessUnit;
use App\Models\Group;
use App\Models\User;
use Faker\Factory as Faker;
use Carbon\Carbon;

class KidsAndCustomersSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('es_MX');

        $complex = Complex::first();
        $businessUnitFut = BusinessUnit::where('name', 'FUT 7 Hipodromo')->first();
        $businessUnitCix = BusinessUnit::where('name', 'CIX Hipodromo')->first();
        $user = User::first();
        $groups = Group::where('is_active', true)->get();

        if (!$complex || !$businessUnitCix || !$businessUnitFut || !$user) {
            $this->command->error('Faltan datos base: Complex, BusinessUnit o User');
            return;
        }

        $this->command->info('Creando clientes, alumnos y jugadores...');

        $bloodTypes = ['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-'];
        $relationships = ['MADRE', 'PADRE', 'MAESTRO'];

        $totalKids = 0;
        $totalAlumnos = 0;
        $totalJugadores = 0;

        for ($i = 0; $i < 50; $i++) {
            $customer = Customer::create([
                'code' => 'CUST-' . strtoupper(uniqid()),
                'full_name' => $faker->firstName . ' ' . $faker->lastName . ' ' . $faker->lastName,
                'email' => $faker->unique()->safeEmail,
                'phone' => '664' . $faker->numerify('#######'),
                'address' => $faker->address,
                'business_unit_id' => collect([
                    $businessUnitFut->id,
                    $businessUnitCix->id,
                ])->random(),
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            $numAlumnos = rand(1, 2);

            for ($j = 0; $j < $numAlumnos; $j++) {
                $birthDate = $faker->dateTimeBetween('-15 years', '-5 years');
                $age = Carbon::parse($birthDate)->age;
                $gender = $faker->randomElement(['M', 'F']);

                $kid = Kid::create([
                    'customer_id' => $customer->id,
                    'full_name' => $faker->firstName($gender === 'M' ? 'male' : 'female') . ' ' . $customer->full_name,
                    'birth_place' => $faker->city . ', ' . $faker->state,
                    'birth_date' => $birthDate,
                    'age' => $age,
                    'gender' => $gender,
                    'group' => $groups->isNotEmpty() ? $groups->random()->id : null,
                    'business_unit_id' => $businessUnitCix->id,
                    'relationship' => $faker->randomElement($relationships),
                    'emergency_phone' => '664' . $faker->numerify('#######'),
                    'type' => 'ALUMNO',
                    'is_active' => true,
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]);

                $hasBoneInjury = rand(1, 10) <= 2;
                $hasMuscleInjury = rand(1, 10) <= 2;
                $hasAllergy = rand(1, 10) <= 3;

                KidMedicalInfo::create([
                    'kid_id' => $kid->id,
                    'bone_injury' => $hasBoneInjury,
                    'bone_injury_detail' => $hasBoneInjury ? $faker->randomElement([
                        'Fractura de brazo hace 2 años',
                        'Esguince de tobillo',
                        'Luxación de hombro',
                    ]) : null,
                    'muscle_injury' => $hasMuscleInjury,
                    'muscle_injury_detail' => $hasMuscleInjury ? $faker->randomElement([
                        'Desgarre muscular en pierna',
                        'Contractura lumbar',
                        'Tendinitis',
                    ]) : null,
                    'has_allergy' => $hasAllergy,
                    'allergy_detail' => $hasAllergy ? $faker->randomElement([
                        'Alergia a cacahuates',
                        'Alergia al polen',
                        'Alergia a mariscos',
                        'Asma',
                    ]) : null,
                    'blood_type' => $faker->randomElement($bloodTypes),
                    'height_cm' => rand(100, 170),
                    'weight_kg' => rand(20, 70),
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]);

                KidDocument::create([
                    'kid_id' => $kid->id,
                    'birth_certificate_url' => 'documents/birth_certificates/' . $kid->id . '.pdf',
                    'curp_or_school_id_url' => 'documents/curp/' . $kid->id . '.pdf',
                    'photos_url' => 'documents/photos/' . $kid->id . '.jpg',
                    'medical_certificate_url' => 'documents/medical/' . $kid->id . '.pdf',
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]);

                $totalKids++;
                $totalAlumnos++;
            }

            $createJugador = rand(1, 100) <= 50;

            if ($createJugador) {
                $birthDate = $faker->dateTimeBetween('-18 years', '-8 years');
                $age = Carbon::parse($birthDate)->age;
                $gender = $faker->randomElement(['M', 'F']);

                Kid::create([
                    'customer_id' => $customer->id,
                    'full_name' => $faker->firstName($gender === 'M' ? 'male' : 'female') . ' ' . $customer->full_name,
                    'birth_place' => $faker->city . ', ' . $faker->state,
                    'birth_date' => $birthDate,
                    'age' => $age,
                    'gender' => $gender,
                    'group' => $groups->isNotEmpty() ? $groups->random()->id : null,
                    'business_unit_id' => $businessUnitCix->id,
                    'relationship' => $faker->randomElement($relationships),
                    'emergency_phone' => '664' . $faker->numerify('#######'),
                    'type' => 'JUGADOR',
                    'is_active' => true,
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]);

                $totalKids++;
                $totalJugadores++;
            }

            if (($i + 1) % 10 === 0) {
                $this->command->info("Creados " . ($i + 1) . " clientes...");
            }
        }

        $this->command->info("\nSeeder completado:");
        $this->command->info("   - 50 clientes creados");
        $this->command->info("   - {$totalKids} kids creados (ALUMNO + JUGADOR)");
        $this->command->info("   - Alumnos: {$totalAlumnos}");
        $this->command->info("   - Jugadores: {$totalJugadores}");

        $withInjuries = KidMedicalInfo::where(function ($q) {
            $q->where('bone_injury', true)->orWhere('muscle_injury', true);
        })->count();

        $withAllergies = KidMedicalInfo::where('has_allergy', true)->count();

        $this->command->table(
            ['Estadística', 'Cantidad'],
            [
                ['Total Kids', $totalKids],
                ['Total Alumnos', $totalAlumnos],
                ['Total Jugadores', $totalJugadores],
                ['Alumnos con lesiones', $withInjuries],
                ['Alumnos con alergias', $withAllergies],
                ['Documentos completos (alumnos)', $totalAlumnos],
            ]
        );

        $males = Kid::where('gender', 'M')->count();
        $females = Kid::where('gender', 'F')->count();

        $this->command->info("\nPor género (todos):");
        $this->command->info("   - Masculino: {$males}");
        $this->command->info("   - Femenino: {$females}");
    }
}
