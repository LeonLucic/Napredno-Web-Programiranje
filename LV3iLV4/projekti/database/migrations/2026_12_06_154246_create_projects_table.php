
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('naziv');
            $table->text('opis');
            $table->decimal('cijena', 12, 2)->default(0);
            $table->text('obavljeni_poslovi')->nullable();
            $table->date('datum_pocetka');
            $table->date('datum_zavrsetka')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
