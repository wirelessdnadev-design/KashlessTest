<?php

namespace App\Services\Notifications;

use App\Models\Customer;
use App\Models\Teams;
use Illuminate\Support\Collection;

/**
 * Generador de destinatarios para campañas de notificación
 * Aplica filtros dinámicos para construir la lista de destinatarios
 * @package App\Services\Notifications
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-05
 */

class RecipientBuilder
{
    public function build(string $recipientBase, array $appliedFilters = []): Collection
    {
        return match($recipientBase) {
            'customers'    => $this->buildCustomers($appliedFilters),
            'kids_parents' => $this->buildKidsParents($appliedFilters),
            'teams'        => $this->buildTeams($appliedFilters),
            default => collect([]),
        };
    }

    protected function buildCustomers(array $filters): Collection
    {
        $query = Customer::query();

        $needsTournaments = $this->filtersInclude($filters, 'tournaments_count');
        $needsRentals     = $this->filtersInclude($filters, ['rentals_count', 'total_spent', 'last_rental_date']);

        if ($needsTournaments) {
            $query->withCount('tournaments as tournaments_count');
        }

        if ($needsRentals) {
            $query->withCount('fieldRentals as rentals_count')
                ->withMax('fieldRentals as last_rental_date', 'date');
        }

        foreach ($filters as $filter) {
            $query = $this->applyFilter($query, $filter);
        }

        return $query->get()->map(fn($customer) => [
            'type'     => 'customer',
            'id'       => $customer->id,
            'name'     => $customer->full_name,
            'email'    => $customer->email,
            'phone'    => $customer->phone,
            'metadata' => [
                'tournaments_count' => $customer->tournaments_count ?? 0,
                'rentals_count'     => $customer->rentals_count ?? 0,
                'total_spent'       => $customer->total_spent ?? 0,
            ],
        ]);
    }

    protected function buildKidsParents(array $filters): Collection
    {
        $query = Customer::query();

        $query->withCount([
            'kids as kids_count',
            'kids as active_kids_count' => fn($q) => $q->where('is_active', true),
        ]);

        foreach ($filters as $filter) {
            $query = $this->applyFilter($query, $filter);
        }

        $query->whereHas('kids');

        return $query->get()->map(fn($customer) => [
            'type'     => 'customer',
            'id'       => $customer->id,
            'name'     => $customer->full_name,
            'email'    => $customer->email,
            'phone'    => $customer->phone,
            'metadata' => [
                'kids_count'        => $customer->kids_count ?? 0,
                'active_kids_count' => $customer->active_kids_count ?? 0,
            ],
        ]);
    }

    protected function buildTeams(array $filters): Collection
    {
        $query = Teams::where('is_active', true)->with('representative');

        foreach ($filters as $filter) {
            $query = $this->applyFilterForTeams($query, $filter);
        }

        return $query->get()
            ->filter(fn($team) => $team->representative !== null)
            ->map(fn($team) => [
                'type'     => 'team',
                'id'       => $team->representative->id,
                'name'     => $team->representative->full_name,
                'email'    => $team->representative->email,
                'phone'    => $team->representative->phone,
                'metadata' => [
                    'team_name' => $team->name,
                ],
            ]);
    }

    protected function applyFilterForTeams($query, array $filter)
    {
        $field = trim((string) ($filter['field'] ?? ''));
        $operator = (string) ($filter['operator'] ?? '=');
        $value = $filter['value'] ?? null;

        if ($value === null || $value === '' || (is_array($value) && empty($value))) {
            return $query;
        }

        if ($field === 'tournament_id') {
            if ($operator === 'in') {
                $tournamentIds = is_array($value) ? $value : [$value];
                return $query->whereHas('tournamentRegistrations', fn ($q) =>
                $q->whereIn('tournament_id', $tournamentIds)
                );
            }
            return $query->whereHas('tournamentRegistrations', fn ($q) =>
            $q->where('tournament_id', '=', $value)
            );
        }

        if ($field === 'matches_count') {
            $subquery = '(
            SELECT COUNT(*)
            FROM tournament_matches
            WHERE tournament_matches.home_team_id = teams.id
               OR tournament_matches.away_team_id = teams.id
        )';

            return $query->whereRaw($subquery . ' ' . $operator . ' ?', [$value]);
        }

        return match ($operator) {
            'between' => $query->whereBetween($field, [$value['min'], $value['max']]),
            'in'      => $query->whereIn($field, is_array($value) ? $value : [$value]),
            default   => $query->where($field, $operator, $value),
        };
    }

    protected function applyFilter($query, array $filter, bool $useHaving = false)
    {
        $field = trim((string) ($filter['field'] ?? ''));
        $operator = (string) ($filter['operator'] ?? '=');
        $value = $filter['value'] ?? null;

        if ($value === null || $value === '' || (is_array($value) && empty($value))) {
            return $query;
        }

        if (is_string($value) && is_numeric($value)) {
            $value = (int) $value;
        }

        if ($field === 'tournaments_count') {
            return $query->whereRaw(
                '(SELECT COUNT(*) FROM tournaments WHERE customers.id = tournaments.customer_id) ' . $operator . ' ?',
                [$value]
            );
        }

        if ($field === 'kids_count') {
            return $query->whereRaw(
                '(select count(*) from "kids" where "customers"."id" = "kids"."customer_id") ' . $operator . ' ?',
                [$value]
            );
        }

        if ($field === 'active_kids_count') {
            return $query->whereRaw(
                '(select count(*) from "kids" where "customers"."id" = "kids"."customer_id" and "kids"."is_active" = true) ' . $operator . ' ?',
                [$value]
            );
        }

        if($field === 'rentals_count') {
            return $query->whereRaw(
                '(SELECT COUNT(*) FROM field_rentals WHERE customers.id = field_rentals.customer_id) ' . $operator . ' ?',
                [$value]
            );
        }

        if ($field === 'last_rental_date') {
            return $query->whereRaw(
                '(SELECT MAX(date) FROM field_rentals WHERE customers.id = field_rentals.customer_id) ' . $operator . ' ?',
                [$value],
            );
        }

        if ($field === 'group_id') {
            if ($operator === 'in') {
                $groupIds = is_array($value) ? $value : [$value];
                return $query->whereHas('kids', fn ($q) => $q->whereIn('group_id', $groupIds));
            }
            return $query->whereHas('kids', fn ($q) => $q->where('group_id', '=', $value));
        }

        if ($field === 'kids_age') {
            return $query->whereHas('kids', function ($q) use ($operator, $value) {
                if ($operator === 'between') {
                    $q->whereBetween('age', [(int) $value['min'], (int) $value['max']]);
                } else {
                    $q->where('age', $operator, (int) $value);
                }
            });
        }

        return match ($operator) {
            'between' => $query->whereBetween($field, [$value['min'], $value['max']]),
            'in'      => $query->whereIn($field, is_array($value) ? $value : [$value]),
            default   => $query->where($field, $operator, $value),
        };
    }

    protected function filtersInclude(array $filters, $fields): bool
    {
        $fields = is_array($fields) ? $fields : [$fields];

        foreach ($filters as $filter) {
            if (in_array($filter['field'], $fields)) {
                return true;
            }
        }

        return false;
    }

    public function count(string $recipientBase, array $appliedFilters = []): int
    {
        return $this->build($recipientBase, $appliedFilters)->count();
    }
}
