<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->string('numero_facture')->unique();
            $table->enum('type', ['vente', 'proforma', 'bordereau'])->default('vente');
            $table->foreignId('client_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->date('date_facture');
            $table->date('date_echeance')->nullable();
            $table->enum('statut', ['brouillon', 'envoyée', 'payée', 'annulée'])->default('brouillon');
            $table->decimal('remise', 18, 2)->default(0);
            $table->decimal('tva', 5, 2)->default(18);
            $table->decimal('montant_ht', 18, 2)->default(0);
            $table->decimal('montant_tva', 18, 2)->default(0);
            $table->decimal('montant_ttc', 18, 2)->default(0);
            $table->text('notes')->nullable();
            $table->text('conditions_paiement')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
