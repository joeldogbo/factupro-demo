<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parametres_entreprise', function (Blueprint $table) {
            $table->id();
            $table->string('nom_entreprise');
            $table->string('slogan')->nullable();
            $table->text('adresse');
            $table->string('ville')->default('Abidjan');
            $table->string('pays')->default('Côte d\'Ivoire');
            $table->string('telephone');
            $table->string('telephone2')->nullable();
            $table->string('email')->nullable();
            $table->string('site_web')->nullable();
            $table->string('rccm')->nullable();
            $table->string('nif')->nullable();
            $table->string('logo_path')->nullable();
            $table->decimal('tva_defaut', 5, 2)->default(18.00);
            $table->text('mentions_facture')->nullable();
            $table->text('conditions_paiement')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres_entreprise');
    }
};
