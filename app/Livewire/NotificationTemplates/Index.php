<?php

namespace App\Livewire\NotificationTemplates;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\NotificationTemplate;

/**
 * Componente Livewire para listar y filtrar plantillas de notificación.
 * Permite búsqueda por nombre, filtrado por tipo de evento y estado activo/inactivo.
 * @package App\Livewire\NotificationTemplates
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2025-12-30
 */

class Index extends Component
{
    use WithPagination;

    public $search          = '';
    public $filter_event    = '';
    public $filter_active   = '';
    public $availableEvents = [];
    public $confirmingDeactivate = false;
    public $templateToDeactivate;

    protected $queryString = ['search', 'filter_event', 'filter_active'];

    public function mount()
    {
        $this->authorize('view', NotificationTemplate::class);
        $this->availableEvents = NotificationTemplate::availableEvents();
    }

    public function updatingSearch() { $this->resetPage(); }
    public function updatingFilterEvent() { $this->resetPage(); }
    public function updatingFilterActive() { $this->resetPage(); }

    public function confirmDeactivate($templateId)
    {
        $template = NotificationTemplate::findOrFail($templateId);
        $this->templateToDeactivate = $template;
        $this->confirmingDeactivate = true;
    }

    public function deactivate()
    {
        if (!$this->templateToDeactivate)
            return;

        try {
            DB::transaction(function () {
                $template = $this->templateToDeactivate;

                $before = $template->toArray();

                $template->update([
                    'is_active'  => false,
                    'updated_by' => auth()->id(),
                ]);

                $after = $template->fresh()->toArray();
                $template->audit('notification_templates.deactivate', $before, $after, true);

                session()->flash('success', 'Plantilla desactivada correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->templateToDeactivate))
                $this->templateToDeactivate->audit('notification_templates.deactivate', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al desactivar la plantilla.');
        }

        $this->confirmingDeactivate = false;
        $this->templateToDeactivate = null;
    }

    public function render()
    {
        $templates = NotificationTemplate::with(['creator', 'updater'])
            ->when($this->search, fn($q) =>
            $q->where('name', 'like', "%{$this->search}%")
            )
            ->when($this->filter_event, fn($q) =>
            $q->where('event_type', $this->filter_event)
            )
            ->when($this->filter_active !== '', fn($q) =>
            $q->where('is_active', $this->filter_active)
            )
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $events = NotificationTemplate::availableEvents();

        return view('livewire.notification-templates.index', [
            'templates' => $templates,
            'events' => $events,
        ])->layout('layouts.app');
    }

}
