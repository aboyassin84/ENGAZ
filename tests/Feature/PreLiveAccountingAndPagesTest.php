<?php

namespace Tests\Feature;

use App\Models\ExpenseType;
use App\Models\Note;
use App\Models\NoteTransfer;
use App\Models\Project;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PreLiveAccountingAndPagesTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Project $project;

    private ExpenseType $expenseType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['id' => 1, 'role' => 'admin']);
        $this->actingAs($this->user);

        Transaction::where('description', 'like', 'QA-%')->delete();
        NoteTransfer::query()->whereHas('fromNote', fn ($q) => $q->where('title', 'like', 'QA-%'))->delete();
        Note::where('title', 'like', 'QA-%')->delete();

        $this->project = Project::firstOrCreate(['name' => 'QA-مشروع-اختبار']);
        $this->expenseType = ExpenseType::firstOrCreate(
            ['name' => 'QA-رواتب'],
            ['icon' => '💰', 'color' => '#16a34a', 'is_active' => true]
        );
    }

    public function test_accounting_math_and_pages(): void
    {
        $noteA = $this->createNote('QA-صفحة-أ', 10000);
        $noteB = $this->createNote('QA-صفحة-ب', 5000);

        $overspend = $this->postJson(route('transactions.store', $noteA), [
            'amount' => 10000.01,
            'description' => 'QA-تجاوز',
            'date' => now()->toDateString(),
        ]);
        $overspend->assertStatus(422);
        $noteA->refresh();
        $this->assertEquals(10000.00, (float) $noteA->remaining_amount);

        $txProject = $this->storeTx($noteA, 2500, 'QA-صرف-مشروع', $this->project->id, null);
        $txPersonal = $this->storeTx($noteA, 1500, 'QA-صرف-شخصي', null, $this->expenseType->id);
        $this->storeTx($noteA, 800, 'QA-غير-مصنف');

        $noteA->refresh();
        $this->assertEquals(5200.00, (float) $noteA->remaining_amount);
        $this->assertEquals('open', $noteA->status);

        $update = $this->putJson(route('transactions.update', $txProject['id']), [
            'amount' => 2000,
            'description' => 'QA-صرف-مشروع',
            'date' => now()->toDateString(),
            'project_id' => $this->project->id,
        ]);
        $update->assertOk()->assertJsonPath('success', true);
        $noteA->refresh();
        $this->assertEquals(5700.00, (float) $noteA->remaining_amount);

        $delete = $this->deleteJson(route('transactions.destroy', $txPersonal['id']));
        $delete->assertOk()->assertJsonPath('success', true);
        $noteA->refresh();
        $this->assertEquals(7200.00, (float) $noteA->remaining_amount);

        $this->storeTx($noteA, 1500, 'QA-صرف-شخصي', null, $this->expenseType->id);
        $noteA->refresh();
        $this->assertEquals(5700.00, (float) $noteA->remaining_amount);

        $raise = $this->putJson(route('notes.update-ajax', $noteA), [
            'title' => 'QA-صفحة-أ',
            'total_amount' => 11000,
        ]);
        $raise->assertOk()->assertJsonPath('success', true);
        $noteA->refresh();
        $this->assertEquals(11000.00, (float) $noteA->total_amount);
        $this->assertEquals(6700.00, (float) $noteA->remaining_amount);

        $transfer = $this->postJson(route('notes.transfer', [$noteA, $noteB]));
        $transfer->assertOk()->assertJsonPath('success', true);

        $noteA->refresh();
        $noteB->refresh();
        $this->assertEquals(0.00, (float) $noteA->remaining_amount);
        $this->assertEquals('closed', $noteA->status);
        $this->assertEquals(6700.00, (float) $noteA->transferred_amount);
        $this->assertEquals(11700.00, (float) $noteB->total_amount);
        $this->assertEquals(11700.00, (float) $noteB->remaining_amount);
        $this->assertEquals(6700.00, (float) $noteB->received_amount);

        $this->storeTx($noteB, 2200, 'QA-صرف-بعد-ترحيل', $this->project->id);
        $noteB->refresh();
        $this->assertEquals(9500.00, (float) $noteB->remaining_amount);

        $notes = Note::where('user_id', $this->user->id)->get();
        $totalNotesAmount = $notes->sum('total_amount') - $notes->sum('transferred_amount');
        $totalExpenses = Transaction::where('user_id', $this->user->id)->sum('amount');
        $totalRemaining = $totalNotesAmount - $totalExpenses;
        $dbRemaining = Note::where('user_id', $this->user->id)->sum('remaining_amount');

        $this->assertEquals(16000.00, (float) $totalNotesAmount, 'أصل الأموال يجب أن يبقى 11000 + 5000');
        $this->assertEquals(6500.00, (float) $totalExpenses);
        $this->assertEquals(9500.00, (float) $totalRemaining);
        $this->assertEquals(9500.00, (float) $dbRemaining, 'مجموع المتبقي في الصفحات يجب أن يطابق الحساب');

        $dashboard = $this->get(route('dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('9,500.00', false);
        $dashboard->assertSee('6,500.00', false);

        $home = $this->get(route('home'));
        $home->assertOk();
        $home->assertSee('QA-صفحة-أ');
        $home->assertSee('QA-صفحة-ب');

        $showA = $this->get(route('notes.show', $noteA));
        $showA->assertOk();
        $showA->assertSee('QA-صرف-مشروع');

        $analysis = $this->get(route('projects.analysis'));
        $analysis->assertOk();

        $apiAll = $this->getJson(route('api.all-transactions-data', [
            'date_from' => now()->startOfMonth()->toDateString(),
            'date_to' => now()->endOfMonth()->toDateString(),
        ]));
        $apiAll->assertOk();
        $apiJson = $apiAll->json();
        $this->assertEquals(4, $apiJson['transaction_count']);
        $this->assertEquals('6,500.00', $apiJson['total_amount']);
        $this->assertEquals('4,200.00', $apiJson['projects_total']);
        $this->assertEquals('1,500.00', $apiJson['personal_total']);
        $this->assertEquals('800.00', $apiJson['unclassified_total']);

        $search = $this->getJson(route('search', ['q' => 'QA-صرف-مشروع']));
        $search->assertOk();
        $this->assertGreaterThanOrEqual(1, $search->json('count'));

        $this->assertPagesLoad();
    }

    private function createNote(string $title, float $amount): Note
    {
        $response = $this->post(route('notes.store'), [
            'title' => $title,
            'total_amount' => $amount,
            'date' => now()->toDateString(),
        ]);
        $response->assertRedirect();

        return Note::where('user_id', $this->user->id)->where('title', $title)->latest('id')->firstOrFail();
    }

    private function storeTx(Note $note, float $amount, string $description, ?int $projectId = null, ?int $expenseTypeId = null): array
    {
        $response = $this->postJson(route('transactions.store', $note), array_filter([
            'amount' => $amount,
            'description' => $description,
            'date' => now()->toDateString(),
            'project_id' => $projectId,
            'expense_type_id' => $expenseTypeId,
        ], fn ($value) => $value !== null));

        $response->assertOk()->assertJsonPath('success', true);

        return $response->json('transaction');
    }

    private function assertPagesLoad(): void
    {
        $note = Note::where('title', 'like', 'QA-%')->first();

        $pages = [
            'dashboard' => route('dashboard'),
            'home' => route('home'),
            'notes.index' => route('notes.index'),
            'notes.create' => route('notes.create'),
            'notes.show' => route('notes.show', $note),
            'notes.data' => route('notes.data', $note),
            'projects.analysis' => route('projects.analysis'),
            'notes.analysis' => route('notes.analysis'),
            'uncategorized' => route('admin.uncategorized.index'),
            'uncategorized.counts' => route('admin.uncategorized.counts'),
            'import' => route('import.show'),
            'users-report' => route('admin.users-report'),
            'users-data' => route('admin.users-data'),
            'profile' => route('profile.edit'),
            'permissions' => route('permissions.index'),
            'users' => route('users.index'),
            'impersonate' => route('impersonate.index'),
            'projects' => route('projects.index'),
            'register' => route('register'),
            'empty' => route('empty'),
            'search-empty' => route('search', ['q' => 'x']),
            'legacy-notes' => url('/Notes/home'),
        ];

        $failed = [];
        foreach ($pages as $name => $url) {
            $response = $this->get($url);
            $status = $response->getStatusCode();
            $ok = in_array($status, [200, 201, 204, 301, 302], true);
            if (! $ok) {
                $failed[$name] = $status.' '.$url;
            }
        }

        try {
            $relations = $this->get(route('admin.users.relations'));
            if ($relations->getStatusCode() >= 500) {
                $failed['users.relations'] = $relations->getStatusCode().' missing UserRelationController';
            }
        } catch (\Throwable $e) {
            $failed['users.relations'] = class_basename($e).': '.$e->getMessage();
        }

        $this->assertSame([], $failed, "صفحات فشلت:\n".json_encode($failed, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    }
}
