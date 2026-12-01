
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['listener', 'artist', 'admin'])
                  ->default('listener');

            $table->string('phone', 30)->nullable();
            $table->string('country', 100)->nullable();
            $table->enum('status', ['active', 'suspended'])
                  ->default('active');

            $table->index('role');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['status']);

            $table->dropColumn([
                'role',
                'phone',
                'country',
                'status'
            ]);
        });
    }
};
