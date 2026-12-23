<?php

namespace Tests\Feature;

use App\Models\ExpenseType;
use App\Models\Note;
use App\Models\Project;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOnlyAccessTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $member;

    private array $requests;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['id' => 1, 'role' => 'admin']);
        // بالدور الافتراضي للعمود، مثل أي مستخدم يضيفه المدير
        $this->member = User::factory()->create()->refresh();
        $project = Project::create(['name' => 'مشروع']);

        // البند ملك المستخدم العادي نفسه، حتى يكون المنع بسبب الصلاحية لا الملكية
        $this->actingAs($this->member)->post(route('notes.store'), [
            'title' => 'صفحة', 'total_amount' => 1000, 'date' => now()->toDateString(),
        ]);
        $this->postJson(route('transactions.store', Note::firstOrFail()), [
            'amount' => 10, 'description' => 'بند', 'date' => now()->toDateString(),
        ])->assertOk();
        $transaction = Transaction::firstOrFail();
        auth()->logout();

        $this->requests = [
            // التصنيف السريع
            ['get', route('admin.uncategorized.index')],
            ['get', route('admin.uncategorized.counts')],
            ['get', route('admin.uncategorized.notes')],
            ['get', route('admin.uncategorized.data')],
            ['post', route('admin.uncategorized.assign-project', $transaction)],
            ['post', route('admin.uncategorized.assign-expense', $transaction)],
            ['post', route('admin.uncategorized.update-notes', $transaction)],
            ['post', route('admin.uncategorized.remove-classification', $transaction)],
            // الدخول باسم مستخدم
            ['get', route('impersonate.index')],
            ['post', route('impersonate.start', $this->admin)],
            // تقارير المستخدمين
            ['get', route('admin.users-report')],
            ['get', route('admin.users-data')],
            // استيراد Excel
            ['get', route('import.show')],
            ['get', route('import.get-notes')],
            ['post', route('import.transactions')],
            // إدارة المشاريع
            ['get', route('admin.projects.index')],
            ['post', route('admin.projects.store')],
            ['put', route('admin.projects.update')],
            ['delete', route('admin.projects.destroy', $project)],
            // التصنيفات
            ['get', route('admin.expense-types.index')],
            ['post', route('admin.expense-types.store')],
            ['put', route('admin.expense-types.update')],
            ['delete', route('admin.expense-types.destroy', ExpenseType::create(['name' => 'تصنيف']))],
            // المستخدمون
            ['get', route('users.index')],
            ['post', route('users.updateStatus', $this->member->id)],
            ['get', route('admin.users.relations')],
            ['put', route('admin.users.relations.update', $this->member)],
            // الصلاحيات
            ['get', route('permissions.index')],
            ['post', route('permissions.store')],
            ['post', route('permissions.assign')],
            ['put', route('permissions.update-user', $this->member)],
            // إضافة مستخدم
            ['get', route('register')],
            ['post', route('register')],
        ];
    }

    public function test_guest_is_sent_to_login(): void
    {
        foreach ($this->requests as [$method, $url]) {
            $this->assertSame(route('login'), $this->$method($url)->headers->get('Location'), "$method $url");
        }
    }

    public function test_member_is_forbidden_everywhere(): void
    {
        $this->actingAs($this->member);

        foreach ($this->requests as [$method, $url]) {
            $this->assertSame(403, $this->$method($url)->getStatusCode(), "$method $url");
        }

        $this->assertDatabaseCount('projects', 1);
        $this->assertDatabaseCount('users', 2);
        $this->assertAuthenticatedAs($this->member);
    }

    public function test_admin_opens_every_page(): void
    {
        $this->actingAs($this->admin);

        foreach ($this->requests as [$method, $url]) {
            if ($method === 'get') {
                $this->assertSame(200, $this->get($url)->getStatusCode(), $url);
            }
        }
    }

    public function test_member_does_not_see_admin_links(): void
    {
        $pages = [
            'admin.uncategorized.index', 'impersonate.index', 'admin.users-report', 'import.show',
            'admin.projects.index', 'admin.expense-types.index', 'users.index', 'permissions.index', 'register',
        ];

        $asMember = $this->actingAs($this->member)->get(route('dashboard'))->assertOk();
        foreach ($pages as $page) {
            $asMember->assertDontSee('href="'.route($page).'"', false);
        }

        $asAdmin = $this->actingAs($this->admin)->get(route('dashboard'))->assertOk();
        foreach ($pages as $page) {
            $asAdmin->assertSee('href="'.route($page).'"', false);
        }
    }

    public function test_admin_can_return_after_impersonating(): void
    {
        $this->actingAs($this->admin)->post(route('impersonate.start', $this->member));
        $this->assertAuthenticatedAs($this->member);
        $this->get(route('users.index'))->assertForbidden();

        $this->post(route('impersonate.stop'));
        $this->assertAuthenticatedAs($this->admin);
    }
}
