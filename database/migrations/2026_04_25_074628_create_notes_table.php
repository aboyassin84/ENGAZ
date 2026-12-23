<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->string('serial_number')->nullable(); // يتكرر بين المستخدمين: لكل مستخدم تسلسله
            $table->string('title');
            $table->decimal('total_amount', 12, 2);
            $table->decimal('remaining_amount', 12, 2);
            $table->enum('status', ['open', 'closed'])->default('open');
            
            $table->foreignId('previous_note_id')
                  ->nullable()
                  ->constrained('notes')
                  ->nullOnDelete();

            $table->decimal('carried_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};