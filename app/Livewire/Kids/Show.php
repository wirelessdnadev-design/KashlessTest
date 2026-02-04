<?php

namespace App\Livewire\Kids;

use Livewire\Component;
use App\Models\Kid;

/**
 * Componente para mostrar el detalle de un niño/alumno
 * Muestra información personal, grupo asignado, inscripciones y mensualidades
 * @package App\Livewire\Kids
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2025-12-22
 */

/**
 * Agregando credenciales al detalle del niño/alumno
 * @author Ian Labrada
 * @version 1.0.1
 * @date 2026-01-19
 */
class Show extends Component
{
    public $kidId;
    public $kid;
    public $activeTab = 'info';

    public function mount($kid)
    {
        $this->kid = Kid::with([
            'customer',
            'groupRelation.category',
            'businessUnit',
            'medicalInfo',
            'documents',
            'studentInscription',
            'reinscriptions' => function($q) {
                $q->orderBy('year', 'desc');
            },
            'monthlies' => function($q) {
                $q->orderBy('period', 'desc');
            },
            'credentials' => function($q) {
                $q->orderBy('created_at', 'desc');
            },
            'creator',
            'updater'
        ])->findOrFail($kid);

        $this->authorize('view', $this->kid);

        $this->kidId = $this->kid->id;
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.kids.show')->layout('layouts.app');
    }
}
