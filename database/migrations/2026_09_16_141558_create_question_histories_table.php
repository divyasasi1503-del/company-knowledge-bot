<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('document_id')
                ->nullable()
                ->constrained('documents')
                ->onDelete('cascade');

            $table->text('question');

            $table->longText('answer');

            $table->integer('source_page')->nullable();

            $table->decimal('confidence_score', 5, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_histories');
    }
};