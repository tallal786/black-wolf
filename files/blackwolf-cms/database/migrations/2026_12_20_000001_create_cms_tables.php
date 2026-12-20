<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('excerpt')->nullable();
            $t->longText('body');
            $t->string('cover_image')->nullable();
            $t->string('meta_description', 300)->nullable();
            $t->boolean('is_published')->default(false);
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });

        Schema::create('messages', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email');
            $t->string('subject');
            $t->text('message');
            $t->string('ip', 45)->nullable();
            $t->boolean('mail_sent')->default(false);
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('tagline')->nullable();
            $t->text('description')->nullable();
            $t->json('features')->nullable();
            $t->string('url')->nullable();
            $t->string('status')->default('live'); // live | soon
            $t->string('logo_letter', 2)->default('B');
            $t->string('color1', 9)->default('#7c5cff');
            $t->string('color2', 9)->default('#22d3ee');
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('icon', 16)->default('✨');
            $t->text('description')->nullable();
            $t->json('tags')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'services', 'products', 'messages', 'posts'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
