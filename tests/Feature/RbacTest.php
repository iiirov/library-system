<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsRole(string $role): User
    {
        $user = User::factory()->create(['role' => $role]);
        $this->actingAs($user);

        return $user;
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/books')->assertRedirect('/login');
    }

    public function test_member_cannot_manage_books_or_users(): void
    {
        $this->actingAsRole('member');

        $this->get('/books')->assertOk();
        $this->get('/books/create')->assertForbidden();
        $this->get('/users')->assertForbidden();
        $this->get('/loans/create')->assertForbidden();
    }

    public function test_librarian_can_manage_books_but_not_users(): void
    {
        $this->actingAsRole('librarian');

        $this->get('/books/create')->assertOk();
        $this->get('/loans/create')->assertOk();
        $this->get('/users')->assertForbidden();
    }

    public function test_admin_can_access_everything(): void
    {
        $this->actingAsRole('admin');

        $this->get('/users')->assertOk();
        $this->get('/books/create')->assertOk();
        $this->get('/dashboard')->assertOk();
    }
}
