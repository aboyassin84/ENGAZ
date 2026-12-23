<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * يضيف جدول سجل الترحيلات وينسخ الروابط الموجودة.
     * لا يغيّر total_amount ولا remaining_amount ولا status في جدول الصفحات.
     */
    public function up(): void
    {
        if (!Schema::hasTable('note_transfers')) {
            Schema::create('note_transfers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
                $table->foreignId('from_note_id')->constrained('notes')->restrictOnDelete();
                $table->foreignId('to_note_id')->constrained('notes')->restrictOnDelete();
                $table->decimal('amount', 12, 2);
                $table->timestamps();

                $table->index(['user_id', 'from_note_id']);
                $table->index('to_note_id');
            });
        }

        $sources = DB::table('notes')
            ->whereNotNull('transferred_to_note_id')
            ->where('transferred_amount', '>', 0)
            ->get(['id', 'user_id', 'transferred_to_note_id', 'transferred_amount', 'updated_at']);

        DB::transaction(function () use ($sources) {
            foreach ($sources as $source) {
                $targetExists = DB::table('notes')->where('id', $source->transferred_to_note_id)->exists();
                if (!$targetExists) {
                    continue;
                }

                $alreadyCopied = DB::table('note_transfers')
                    ->where('from_note_id', $source->id)
                    ->where('to_note_id', $source->transferred_to_note_id)
                    ->exists();
                if ($alreadyCopied) {
                    continue;
                }

                $recordedAt = $source->updated_at ?? now();

                DB::table('note_transfers')->insert([
                    'user_id' => $source->user_id,
                    'from_note_id' => $source->id,
                    'to_note_id' => $source->transferred_to_note_id,
                    'amount' => $source->transferred_amount,
                    'created_at' => $recordedAt,
                    'updated_at' => $recordedAt,
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('note_transfers');
    }
};
