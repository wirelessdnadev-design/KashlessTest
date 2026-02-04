<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Componente  'Pagination' para sustitur el que viene por defecto y altera el diseño.
 * @package App\View\Components
 * @author Eduardo Galindo
 * @version 1.0.0
 */

class Pagination extends Component
{
    public $paginator;
    public $pages;
    public $showDots;
    public $lastPage;

    public function __construct(LengthAwarePaginator $paginator)
    {
        $this->paginator = $paginator;

        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();

        // Calcular páginas a mostrar
        if ($currentPage <= 3) {
            $this->pages = range(1, min(4, $lastPage));
        } elseif ($currentPage >= $lastPage - 2) {
            $this->pages = range(max(1, $lastPage - 3), $lastPage);
        } else {
            $this->pages = range($currentPage - 1, min($currentPage + 2, $lastPage - 1));
        }

        $this->showDots = !in_array($lastPage, $this->pages) && $lastPage > 4;
        $this->lastPage = $lastPage;
    }

    public function render()
    {
        return view('components.pagination');
    }
}
