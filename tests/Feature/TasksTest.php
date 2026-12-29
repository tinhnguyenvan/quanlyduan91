<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TasksTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $this->get(route('tasks.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_see_the_task_list()
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('tasks/Index')
                ->has('board.tasks', 12)
                ->where('board.isSample', true));
    }
}
