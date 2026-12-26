<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_chunks', function (Blueprint $table) {

            $table->id();

            $table->foreignId('document_id')
                ->constrained('documents')
                ->onDelete('cascade');

            $table->longText('content');

            $table->longText('embedding')->nullable();

            $table->integer('page_number')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_chunks');
    }
};