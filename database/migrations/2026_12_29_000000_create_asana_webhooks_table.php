<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asana_webhooks', static function (Blueprint $table): void {
            $table->id();
            $table->string('token')->unique();
            $table->string('resource_gid')->index();
            $table->string('webhook_gid')->nullable()->unique();
            $table->text('secret')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asana_webhooks');
    }
};
