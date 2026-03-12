<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recurring_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete(); // dernière invoice générée
            $table->string('name');
            $table->string('status')->default('active'); // active, paused, cancelled
            $table->string('frequency'); // weekly, monthly, quarterly, yearly
            $table->integer('frequency_value')->default(1); // toutes les X fréquences
            $table->date('start_date');
            $table->date('next_invoice_date');
            $table->date('end_date')->nullable(); // null = illimité
            $table->integer('max_occurrences')->nullable(); // null = illimité
            $table->integer('total_sent')->default(0);
            $table->integer('payment_terms')->default(30);
            $table->boolean('auto_send')->default(false);
            $table->json('template')->nullable(); // données de la facture modèle
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recurring_invoices');
    }
};
