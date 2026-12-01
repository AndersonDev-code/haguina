
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('subscription_id')
                  ->nullable()
                  ->constrained('subscriptions')
                  ->nullOnDelete();

            // Prestataire de paiement
            $table->string('provider')->nullable();

            // Exemple : airtel_money, moov_money, card
            $table->string('payment_method');

            $table->decimal('amount', 12, 2);
            $table->char('currency', 3)->default('XAF');

            // Identifiants de transaction
            $table->string('transaction_reference')
                  ->nullable()
                  ->unique();

            $table->string('provider_transaction_id')
                  ->nullable()
                  ->index();

            $table->enum('status', [
                'pending',
                'successful',
                'failed',
                'refunded'
            ])->default('pending');

            $table->timestamp('paid_at')->nullable();

            // Informations techniques retournées par le prestataire
            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
