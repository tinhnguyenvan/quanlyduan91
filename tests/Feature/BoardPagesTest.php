<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BoardPagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string}>
     */
    public static function pages(): array
    {
        return [
            'dự án' => ['projects.index', 'projects/Index'],
            'lịch biểu' => ['calendar.index', 'calendar/Index'],
            'thông báo' => ['notifications.index', 'notifications/Index'],
            'tài liệu' => ['documents.index', 'documents/Index'],
            'thu chi' => ['finance.index', 'finance/Index'],
            'phòng ban' => ['departments.index', 'departments/Index'],
            'nhân sự' => ['people.index', 'people/Index'],
            'thêm' => ['more.index', 'more/Index'],
        ];
    }

    #[DataProvider('pages')]
    public function test_guests_are_redirected_to_the_login_page(string $route): void
    {
        $this->get(route($route))->assertRedirect(route('login'));
    }

    #[DataProvider('pages')]
    public function test_authenticated_users_can_open_the_page(string $route, string $component): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route($route))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component($component)
                ->has('board.members', 5)
                ->has('board.documents', 8)
                ->has('board.transactions', 8));
    }
}
