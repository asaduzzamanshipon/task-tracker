<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    // TC-01: Valid registration
    public function test_user_can_register_with_valid_data(): void
    {
        $response = $this->post(route('register'), [
            'name'                  => 'Test User',
            'email'                 => 'test@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    // TC-02: Invalid registration – missing required fields
    public function test_registration_fails_without_required_fields(): void
    {
        $response = $this->post(route('register'), []);
        $response->assertSessionHasErrors(['name', 'email', 'password']);
    }

    // TC-03: Valid login
    public function test_user_can_login_with_correct_credentials(): void
    {
        $user = User::factory()->create(['password' => bcrypt('secret123')]);

        $response = $this->post(route('login'), [
            'email'    => $user->email,
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    // TC-04: Wrong password
    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create();

        $response = $this->post(route('login'), [
            'email'    => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    // TC-05: Logout
    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('logout'));
        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }
}

class TaskCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    // TC-06: Create task with valid data
    public function test_user_can_create_task(): void
    {
        $response = $this->post(route('tasks.store'), [
            'title'    => 'My Test Task',
            'priority' => 'high',
            'status'   => 'pending',
            'category' => 'work',
        ]);

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', [
            'title'   => 'My Test Task',
            'user_id' => $this->user->id,
        ]);
    }

    // TC-07: Create task – empty title (validation)
    public function test_task_creation_fails_without_title(): void
    {
        $response = $this->post(route('tasks.store'), [
            'priority' => 'low',
            'status'   => 'pending',
            'category' => 'personal',
        ]);
        $response->assertSessionHasErrors('title');
    }

    // TC-08: Update task
    public function test_user_can_update_own_task(): void
    {
        $task = Task::factory()->create(['user_id' => $this->user->id, 'title' => 'Old Title']);

        $this->put(route('tasks.update', $task), [
            'title'    => 'New Title',
            'priority' => 'medium',
            'status'   => 'in_progress',
            'category' => 'study',
        ]);

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'New Title']);
    }

    // TC-09: Delete task
    public function test_user_can_delete_own_task(): void
    {
        $task = Task::factory()->create(['user_id' => $this->user->id]);
        $this->delete(route('tasks.destroy', $task));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    // TC-10: Cannot access another user's task
    public function test_user_cannot_edit_other_users_task(): void
    {
        $other = User::factory()->create();
        $task  = Task::factory()->create(['user_id' => $other->id]);

        $this->get(route('tasks.edit', $task))->assertForbidden();
    }

    // TC-11: Toggle task complete
    public function test_user_can_toggle_task_status(): void
    {
        $task = Task::factory()->create(['user_id' => $this->user->id, 'status' => 'pending']);
        $this->patch(route('tasks.toggle', $task));
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'completed']);
    }

    // TC-12: Search tasks
    public function test_user_can_search_tasks(): void
    {
        Task::factory()->create(['user_id' => $this->user->id, 'title' => 'Fix login bug']);
        Task::factory()->create(['user_id' => $this->user->id, 'title' => 'Write documentation']);

        $response = $this->get(route('tasks.index', ['search' => 'login']));
        $response->assertSee('Fix login bug');
        $response->assertDontSee('Write documentation');
    }

    // TC-13: Filter by status
    public function test_user_can_filter_tasks_by_status(): void
    {
        Task::factory()->create(['user_id' => $this->user->id, 'status' => 'completed']);
        Task::factory()->create(['user_id' => $this->user->id, 'status' => 'pending']);

        $response = $this->get(route('tasks.index', ['status' => 'completed']));
        $response->assertOk();
    }

    // TC-14: Dashboard shows correct stats
    public function test_dashboard_shows_task_statistics(): void
    {
        Task::factory()->count(3)->create(['user_id' => $this->user->id, 'status' => 'pending']);
        Task::factory()->count(2)->create(['user_id' => $this->user->id, 'status' => 'completed']);

        $response = $this->get(route('dashboard'));
        $response->assertOk();
        $response->assertSee('5'); // total tasks
    }

    // TC-15: Guest redirected to login
    public function test_guest_is_redirected_to_login(): void
    {
        $this->post(route('logout'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('tasks.index'))->assertRedirect(route('login'));
    }
}
