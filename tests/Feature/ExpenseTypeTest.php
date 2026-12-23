<?php

namespace Tests\Feature;

use App\Models\ExpenseType;
use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseTypeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['id' => 1, 'role' => 'admin']));
    }

    private function row(ExpenseType $type, array $change = []): array
    {
        return $change + ['name' => $type->name, 'icon' => $type->icon, 'color' => $type->color, 'is_active' => 1, 'admin_only' => 0];
    }

    private function make(string $name): ExpenseType
    {
        $this->post(route('admin.expense-types.store'), ['name' => $name, 'icon' => '⛽', 'color' => '#112233'])
            ->assertSessionHasNoErrors();

        return ExpenseType::where('name', $name)->firstOrFail();
    }

    public function test_add_and_reject_duplicate_or_markup(): void
    {
        $this->make('وقود');

        foreach (['وقود', '<b>x</b>'] as $name) {
            $this->post(route('admin.expense-types.store'), ['name' => $name, 'icon' => '⛽', 'color' => '#112233'])
                ->assertSessionHasErrors('name');
        }
        $this->assertDatabaseCount('expense_types', 1);
    }

    public function test_two_names_can_be_swapped(): void
    {
        [$a, $b] = [$this->make('أول'), $this->make('ثان')];

        $this->put(route('admin.expense-types.update'), ['types' => [
            $a->id => $this->row($a, ['name' => 'ثان']),
            $b->id => $this->row($b, ['name' => 'أول']),
        ]])->assertSessionHasNoErrors();

        $this->assertSame('ثان', $a->fresh()->name);
        $this->assertSame('أول', $b->fresh()->name);
    }

    public function test_hidden_type_leaves_new_items_but_stays_on_old_ones(): void
    {
        $type = $this->make('وقود');
        foreach (['قديمة', 'جديدة'] as $title) {
            $this->post(route('notes.store'), ['title' => $title, 'total_amount' => 100, 'date' => now()->toDateString()]);
        }
        [$old, $new] = [Note::firstWhere('title', 'قديمة'), Note::firstWhere('title', 'جديدة')];
        $this->postJson(route('transactions.store', $old), [
            'amount' => 10, 'description' => 'بند', 'date' => now()->toDateString(), 'expense_type_id' => $type->id,
        ])->assertOk();

        $this->put(route('admin.expense-types.update'), ['types' => [$type->id => $this->row($type, ['is_active' => 0])]])
            ->assertSessionHasNoErrors();

        $this->get(route('notes.show', $new))->assertOk()->assertDontSee('⛽ وقود');
        $this->get(route('notes.show', $old))->assertOk()->assertSee('⛽ وقود');
        $this->get(route('projects.analysis'))->assertOk()->assertSee('⛽ وقود');

        $this->delete(route('admin.expense-types.destroy', $type))->assertSessionHas('error');
        $this->assertModelExists($type);
    }

    public function test_unused_type_can_be_deleted(): void
    {
        $type = $this->make('مؤقت');
        $this->delete(route('admin.expense-types.destroy', $type))->assertSessionHas('success');
        $this->assertModelMissing($type);
    }

    public function test_admin_only_type_is_hidden_and_refused_for_members(): void
    {
        $type = $this->make('سري');
        $this->put(route('admin.expense-types.update'), ['types' => [$type->id => $this->row($type, ['admin_only' => 1])]])
            ->assertSessionHasNoErrors();
        $this->assertSame([1], $type->fresh()->user_ids);

        // المدير ما زال يستخدمه
        $this->post(route('notes.store'), ['title' => 'مدير', 'total_amount' => 100, 'date' => now()->toDateString()]);
        $item = ['amount' => 10, 'description' => 'بند', 'date' => now()->toDateString(), 'expense_type_id' => $type->id];
        $this->postJson(route('transactions.store', Note::firstWhere('title', 'مدير')), $item)->assertOk();

        $member = User::factory()->create()->refresh();
        $this->actingAs($member);
        $this->post(route('notes.store'), ['title' => 'عضو', 'total_amount' => 100, 'date' => now()->toDateString()]);
        $note = Note::firstWhere('title', 'عضو');

        $this->get(route('notes.show', $note))->assertOk()->assertDontSee('⛽ سري');
        $this->get(route('projects.analysis'))->assertOk()->assertDontSee('⛽ سري');
        $this->postJson(route('transactions.store', $note), $item)->assertStatus(422);
        $this->assertSame(0, $note->transactions()->count());

        // بند قديم للعضو بهذا التصنيف: يُعدَّل دون أن يفقد تصنيفه
        $this->postJson(route('transactions.store', $note), ['expense_type_id' => null] + $item)->assertOk();
        $old = $note->transactions()->first();
        $old->update(['expense_type_id' => $type->id]);
        $this->putJson(route('transactions.update', $old), ['amount' => 20] + $item)->assertOk();
        $this->assertSame($type->id, $old->fresh()->expense_type_id);
        $this->get(route('notes.show', $note))->assertSee('value="'.$type->id.'" disabled', false);
    }

    public function test_scalar_user_ids_from_the_live_data_are_restricted_too(): void
    {
        $type = $this->make('قديم');
        \DB::table('expense_types')->where('id', $type->id)->update(['user_ids' => '1']);

        $this->assertTrue($type->fresh()->isRestricted());
        $this->assertSame(1, ExpenseType::availableTo(User::find(1))->count());
        $this->assertSame(0, ExpenseType::availableTo(User::factory()->create()->refresh())->count());
    }
}
