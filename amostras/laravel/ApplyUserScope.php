<?php

declare(strict_types=1);

namespace Portfolio\Access;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

final class ApplyUserScope
{
    /**
     * Aplica isolamento de registros sem acoplar a regra a um controller.
     *
     * @param Builder<\Illuminate\Database\Eloquent\Model> $query
     * @param array<string, string> $columns
     */
    public function to(Builder $query, User $user, array $columns): Builder
    {
        if ($user->isAdministrator()) {
            return $query;
        }

        return match ($user->role) {
            'customer' => $this->whereAllowed(
                $query,
                $columns['customer'] ?? null,
                $user->customerIds(),
            ),
            'partner' => $this->whereAllowed(
                $query,
                $columns['partner'] ?? null,
                $user->partnerIds(),
            ),
            'employee' => $this->whereAllowed(
                $query,
                $columns['employee'] ?? null,
                [$user->getKey()],
            ),
            default => $query->whereRaw('1 = 0'),
        };
    }

    /** @param list<int> $ids */
    private function whereAllowed(Builder $query, ?string $column, array $ids): Builder
    {
        if ($column === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereIn($column, $ids ?: [0]);
    }
}
