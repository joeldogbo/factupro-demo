<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historique_activites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('modele');
            $table->unsignedBigInteger('modele_id')->nullable();
            $table->string('description');
            $table->string('ip_address', 45)->nullable();
            $table->json('donnees')->nullable();
            $table->timestamps();

            $table->index(['modele', 'modele_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historique_activites');
    }
};
