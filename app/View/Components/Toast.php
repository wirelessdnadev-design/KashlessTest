<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
/**
 * Componente de notificación tipo "toast" para mostrar mensajes breves al usuario.
 * Soporta diferentes tipos de mensajes (success, error, warning, info) con estilos y iconos específicos.
 * Permite configurar el tiempo de visualización antes de desaparecer automáticamente por defecto son 4s.
 * Si no se proporcionan tipo y mensaje, intenta obtenerlos de la sesión (útil para mensajes flash).
 * @package App\View\Components
 * @author Julio Flores
 * @version 1.0.0
 */
class Toast extends Component
{
    public string $type;
    public string $message;
    public array $colors;
    public string $icon;
    public int $timeout;

    public function __construct(string $type = '', string $message = '', int $timeout = 4000)
    {

        if (empty($type) && empty($message)) {
            $this->detectFromSession();
        } else {
            $this->type = strtolower(trim($type ?: 'info'));
            $this->message = $message;
        }

        $this->timeout = $timeout;
        $this->colors  = $this->colorClasses();
        $this->icon    = $this->icon();
    }

    protected function detectFromSession()
    {
        $types = ['success', 'error', 'warning', 'info'];

        foreach ($types as $type) {
            if (session()->has($type)) {
                $this->type = $type;
                $this->message = session($type);
                return;
            }
        }

        $this->type = '';
        $this->message = '';
    }

    public function render()
    {
        if (empty($this->message)) {
            return '';
        }

        return view('components.toast');
    }

    public function colorClasses()
    {
        $type = strtolower(trim($this->type));

        return match ($type) {
            'success' => [
                'bg' => 'bg-green-100',
                'border' => 'border-green-200',
                'text' => 'text-green-800',
                'icon' => 'text-green-600',
            ],
            'error' => [
                'bg' => 'bg-red-100',
                'border' => 'border-red-200',
                'text' => 'text-red-800',
                'icon' => 'text-red-600',
            ],
            'warning' => [
                'bg' => 'bg-yellow-100',
                'border' => 'border-yellow-200',
                'text' => 'text-yellow-800',
                'icon' => 'text-yellow-600',
            ],
            default => [
                'bg' => 'bg-blue-100',
                'border' => 'border-blue-200',
                'text' => 'text-blue-800',
                'icon' => 'text-blue-600',
            ]
        };
    }

    public function icon()
    {
        $type = strtolower(trim($this->type));

        return match ($type) {
            'success' => 'check_circle',
            'error' => 'error',
            'warning' => 'warning',
            default => 'info',
        };
    }
}
