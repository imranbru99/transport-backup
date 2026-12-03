<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0485_diary', function (Blueprint $table) {
            $table->id();
            $table->string('entry_title');
            $table->date('happened_on')->nullable();
            $table->text('entry_body')->nullable();
            $table->string('severity');
            $table->string('witness_name');
            $table->string('attachment_ref');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0485_diary');
    }
};
