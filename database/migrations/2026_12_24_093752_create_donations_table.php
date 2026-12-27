<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->enum('type', ['offrande_messe', 'dime', 'don_special', 'charite', 'autre']);
            $table->decimal('amount', 15, 2);
            $table->string('donor_name')->nullable();
            $table->string('donor_phone')->nullable();
            $table->string('mass_intention')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('account_id')->constrained()->onDelete('restrict');
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('donations');
    }
};