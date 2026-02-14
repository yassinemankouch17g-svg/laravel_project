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
            Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 50)->unique();
            $table->string('titre', 150);
            $table->text('description')->nullable();
            $table->enum('type', ['facture','contrat','rapport','autre']);
            $table->string('fichier');
            $table->enum('statut', ['en_attente','valide','rejete']);
            $table->date('date_depot');
            $table->decimal('montant', 10, 2)->nullable();
            $table->boolean('est_actif')->default(true);
            $table->foreignId('categorie_id') ->constrained('categories')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
