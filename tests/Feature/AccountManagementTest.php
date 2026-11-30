<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_every_customer_and_user_action(): void
    {
        $customer = Customer::factory()->create();
        $user = User::factory()->create();

        $this->get(route('dashboard'))->assertRedirect(route('login'));

        foreach (['customers' => $customer, 'users' => $user] as $resource => $record) {
            foreach (['index', 'create', 'show', 'edit'] as $action) {
                $parameters = in_array($action, ['show', 'edit']) ? [$record] : [];
                $this->get(route("{$resource}.{$action}", $parameters))
                    ->assertRedirect(route('login'));
            }
            $this->post(route("{$resource}.store"), [])->assertRedirect(route('login'));
            $this->put(route("{$resource}.update", $record), [])->assertRedirect(route('login'));
            $this->patch(route("{$resource}.update", $record), [])->assertRedirect(route('login'));
            $this->delete(route("{$resource}.destroy", $record))->assertRedirect(route('login'));
        }

        $this->assertDatabaseCount('customers', 1);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_logged_in_users_can_open_every_management_page(): void
    {
        $actor = User::factory()->create();
        $customer = Customer::factory()->create();
        $this->actingAs($actor);
        $this->get(route('dashboard'))->assertOk();

        foreach (['customers' => $customer, 'users' => $actor] as $resource => $record) {
            foreach (['index', 'create', 'show', 'edit'] as $action) {
                $parameters = in_array($action, ['show', 'edit']) ? [$record] : [];
                $this->get(route("{$resource}.{$action}", $parameters))->assertOk();
            }
        }
    }

    public function test_logged_in_users_can_create_update_and_delete_a_customer(): void
    {
        $this->actingAs(User::factory()->create());
        $data = ['name' => 'Ana Santos', 'email' => 'ana@example.test', 'phone' => '09170000001', 'address' => 'Manila'];
        $this->post(route('customers.store'), $data)->assertRedirect(route('customers.index'));
        $customer = Customer::where('email', $data['email'])->firstOrFail();
        $this->assertDatabaseHas('customers', $data);

        $this->put(route('customers.update', $customer), [...$data, 'name' => 'Ana Reyes'])
            ->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'name' => 'Ana Reyes']);
        $this->delete(route('customers.destroy', $customer))->assertRedirect(route('customers.index'));
        $this->assertModelMissing($customer);
    }

    public function test_duplicate_customer_email_is_rejected(): void
    {
        $customer = Customer::factory()->create();
        $this->actingAs(User::factory()->create())
            ->post(route('customers.store'), ['name' => 'Duplicate', 'email' => $customer->email])
            ->assertSessionHasErrors('email');
        $this->assertDatabaseCount('customers', 1);
    }

    public function test_user_passwords_are_hashed_and_blank_updates_preserve_them(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post(route('users.store'), [
            'name' => 'Test Staff', 'email' => 'staff@example.test',
            'password' => 'ExamplePass123!', 'password_confirmation' => 'ExamplePass123!',
        ])->assertRedirect(route('users.index'));
        $staff = User::where('email', 'staff@example.test')->firstOrFail();
        $originalHash = $staff->password;
        $this->assertTrue(Hash::check('ExamplePass123!', $originalHash));
        $this->assertNotSame('ExamplePass123!', $originalHash);

        $this->put(route('users.update', $staff), [
            'name' => 'Updated Staff', 'email' => $staff->email,
            'password' => '', 'password_confirmation' => '',
        ])->assertRedirect(route('users.index'));
        $this->assertSame($originalHash, $staff->fresh()->password);
        $this->assertSame('Updated Staff', $staff->fresh()->name);

        $this->patch(route('users.update', $staff), [
            'name' => 'Updated Staff', 'email' => $staff->email,
            'password' => 'ChangedPass123!', 'password_confirmation' => 'ChangedPass123!',
        ])->assertRedirect(route('users.index'));
        $this->assertTrue(Hash::check('ChangedPass123!', $staff->fresh()->password));
        $this->delete(route('users.destroy', $staff))->assertRedirect(route('users.index'));
        $this->assertModelMissing($staff);
    }

    public function test_password_confirmation_is_required_when_creating_users(): void
    {
        $this->actingAs(User::factory()->create())->post(route('users.store'), [
            'name' => 'Invalid Staff', 'email' => 'invalid@example.test',
            'password' => 'ExamplePass123!', 'password_confirmation' => 'DifferentPass123!',
        ])->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', ['email' => 'invalid@example.test']);
    }

    public function test_deleting_your_own_account_ends_your_session(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->delete(route('users.destroy', $user))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertModelMissing($user);
        $this->get(route('customers.index'))->assertRedirect(route('login'));
    }

    public function test_logging_out_removes_access_to_management_pages(): void
    {
        $this->actingAs(User::factory()->create())->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();
        $this->get(route('customers.index'))->assertRedirect(route('login'));
        $this->get(route('users.index'))->assertRedirect(route('login'));
    }
}
