<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('todos', function (Blueprint $table) {
            $table->id(); // bigIncrements (clé primaire auto-incrémentée)

            $table->string('title'); // titre obligatoire

            $table->text('description')->nullable(); // description optionnelle

            $table->boolean('completed')->default(false); // statut (false par défaut)

            $table->enum('priority', ['low', 'medium', 'high'])->default('low'); // priorité

            $table->timestamps(); // created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};