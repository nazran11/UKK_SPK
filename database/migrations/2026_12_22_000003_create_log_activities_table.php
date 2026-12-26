<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('log_activities')) {
            return;
        }

        Schema::create('log_activities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('subject');
            $table->text('url');
            $table->string('method', 10);
            $table->string('ip_address', 45)->nullable();
            $table->text('agent')->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id_user')
                ->on('users')
                ->nullOnDelete();

            $table->index(['created_at', 'method']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_activities');
    }
};
