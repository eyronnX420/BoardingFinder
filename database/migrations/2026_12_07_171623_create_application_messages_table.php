
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_messages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('rental_application_id')
                ->constrained('rental_applications')
                ->cascadeOnDelete();

            $table->foreignId('sender_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('message');

            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            $table->index(['rental_application_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_messages');
    }
};
