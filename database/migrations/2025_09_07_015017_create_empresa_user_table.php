<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** 
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('empresa_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('papel', ['owner','manager','member'])->default('member');
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->unique(['empresa_id','user_id']);      // 1 vínculo por empresa
            $table->index(['empresa_id','papel']);         // filtros
            $table->index(['empresa_id','ativo']);         // filtros
        });
    }
    public function down(): void {
        Schema::dropIfExists('empresa_user');
    }
};
