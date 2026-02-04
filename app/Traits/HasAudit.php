<?php

namespace App\Traits;

use App\Models\Audit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait HasAudit
{
    /**
     * Trait para registrar auditoria.
     *
     * Permite registrar acciones realizadas sobre el modelo que utiliza este trait, dicho registro cuenta con el user, la accion
     * que realiza ej:'complex.deactivate' asi como el before y after si la accion lo requiere asi como si la accion no es exitoso
     * se guarda el error en error message asi como en el success se marca como no exitosa.
     * @author Ian Labrada
     * @version 1.0.0
     * @param string $action Nombre de la acción, ej: 'complex.deactivate'
     * @param mixed|null $before Estado anterior del modelo (opcional)
     * @param mixed|null $after Estado posterior del modelo (opcional)
     * @param bool $success Indica si la acción fue exitosa (por defecto true)
     * @param string|null $error_message Mensaje de error en caso de fallo (opcional)
     * @param string|null $device Identificador del dispositivo (opcional)
     * @return void
     */
    public function audit(string $action, $before = null, $after = null,$success = true,$error_message=null,$device=null): void
    {
        try {
            Audit::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'register_id' => $this->id ?? null,
                'success' => $success,
                'before_json' => $before ? json_encode($before) : null,
                'after_json' => $after ? json_encode($after) : null,
                'error_message' => $error_message ?? null,
                'ip' => Request::ip(),
                'user_agent' => Request::header('User-Agent'),
                'device_id' => $device ?? null,
            ]);
        } catch (\Throwable $e) {
            \Log::error('Error al registrar auditoría', [
                'action' => $action,
                'register_id' => $this->id ?? null,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
