<?php

namespace Database\Seeders;

use App\Models\BusinessUnit;
use App\Models\Concession;
use App\Models\TicketPolicy;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TicketPolicySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $itUser = User::where('email', 'it@xolos.com.mx')->first();

        if (!$itUser) {
            throw new \Exception('No se pudo encontrar el usuario "it@xolos.com.mx" para asignar created_by.');
        }

        $ticketPolicy = [
            ['content' => 'Politicas de estacionamiento.', 'businessUnit' => 'CIX Hipodromo'],
            ['content' => 'Reglamento FUT 7',              'businessUnit' => 'FUT 7 Hipodromo'],
            ['content' => 'Terminos y condiciones',        'concession'   => 'Oveja Negra Hipodromo'],
        ];

        foreach ($ticketPolicy as $data) {
            $businessUnitId = null;
            $concessionId   = null;

            if (isset($data['businessUnit'])) {
                $businessUnit = BusinessUnit::where('name', $data['businessUnit'])->first();
                if (!$businessUnit) {
                    throw new \Exception("No se encontró la Unidad de Negocio '{$data['businessUnit']}' para el TicketQr '{$data['name']}'.");
                }
                $businessUnitId = $businessUnit->id;
            }

            if (isset($data['concession'])) {
                $concession = Concession::where('name', $data['concession'])->first();
                if (!$concession) {
                    throw new \Exception("No se encontró la Concesión '{$data['concession']}' para el TicketQr '{$data['name']}'.");
                }
                $concessionId = $concession->id;
            }

            TicketPolicy::create([
                'id'               => (string) Str::ulid(),
                'code'             => strtoupper(Str::random(32)),
                'content'          => $data['content'],
                'business_unit_id' => $businessUnitId,
                'concession_id'    => $concessionId,
                'created_by'       => $itUser->id,
                'updated_by'       => $itUser->id,
                'is_active'        => true,
            ]);
        }
    }
}
