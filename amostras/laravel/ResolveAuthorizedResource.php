<?php

declare(strict_types=1);

namespace Portfolio\Access;

use App\Models\User;

interface ResourceCatalog
{
    /** @return array<string, mixed>|null */
    public function findBySlug(string $slug): ?array;
}

interface ResourcePolicy
{
    /** @param array<string, mixed> $resource */
    public function view(User $user, array $resource): bool;
}

final class ResolveAuthorizedResource
{
    public function __construct(
        private ResourceCatalog $catalog,
        private ResourcePolicy $policy,
    ) {
    }

    /** @return array<string, mixed> */
    public function handle(string $slug, User $user): array
    {
        $resource = $this->catalog->findBySlug($slug);

        abort_if($resource === null, 404);
        abort_unless($this->policy->view($user, $resource), 403);

        return $resource;
    }
}
