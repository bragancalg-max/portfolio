<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Resource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ResourceAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_view_any_resource(): void
    {
        $administrator = User::factory()->administrator()->create();
        $resource = Resource::factory()->create();

        $this->actingAs($administrator)
            ->get(route('resources.show', $resource))
            ->assertOk();
    }

    public function test_customer_cannot_view_resource_from_another_account(): void
    {
        $customer = User::factory()->customer()->create();
        $resource = Resource::factory()->forAnotherAccount()->create();

        $this->actingAs($customer)
            ->get(route('resources.show', $resource))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_authentication(): void
    {
        $resource = Resource::factory()->create();

        $this->get(route('resources.show', $resource))
            ->assertRedirectToRoute('login');
    }
}
