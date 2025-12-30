<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id(); // Auto-increment ID
            $table->string('title'); // Post title
            $table->text('content'); // Post content
            $table->string('author')->default('Anonymous'); // Author name
            $table->timestamps(); // created_at aur updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('posts');
    }
};
