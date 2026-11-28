<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marcas', function (Blueprint $table): void {
            $table->id();
            $table->string('nome', 120)->unique();
            $table->string('slug', 180)->unique();
            $table->text('descricao');
            $table->string('imagem_url', 2048);
            $table->string('imagem_public_id')->nullable();
            $table->timestamps();
        });

        Schema::create('sapatilhas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('marca_id')->constrained('marcas')->restrictOnDelete();
            $table->string('nome', 150);
            $table->string('slug', 180)->unique();
            $table->text('descricao');
            $table->decimal('preco', 10, 2)->index();
            $table->string('cor', 90);
            $table->string('genero', 20);
            $table->string('categoria', 20)->index();
            $table->unsignedInteger('stock');
            $table->string('imagem_url', 2048);
            $table->string('imagem_public_id')->nullable();
            $table->timestamps();
            $table->index(['created_at', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sapatilhas');
        Schema::dropIfExists('marcas');
    }
};
