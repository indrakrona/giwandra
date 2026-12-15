<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->json('blocks')->nullable();
            $t->boolean('is_published')->default(true);
            $t->boolean('show_in_nav')->default(false);
            $t->unsignedInteger('nav_order')->default(0);
            $t->string('seo_title')->nullable();
            $t->text('seo_description')->nullable();
            $t->string('og_image')->nullable();
            $t->boolean('noindex')->default(false);
            $t->timestamps();
        });

        Schema::create('companies', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('sector')->nullable();
            $t->string('founded')->nullable();
            $t->string('website_url')->nullable();
            $t->text('summary')->nullable();
            $t->longText('body')->nullable();
            $t->text('role')->nullable();
            $t->string('logo')->nullable();
            $t->string('logo_text')->nullable();
            $t->string('cover')->nullable();
            $t->string('cover_position')->nullable();
            $t->json('gallery')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_published')->default(true);
            $t->string('seo_title')->nullable();
            $t->text('seo_description')->nullable();
            $t->timestamps();
        });

        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('category')->nullable();
            $t->text('excerpt')->nullable();
            $t->longText('body')->nullable();
            $t->string('image')->nullable();
            $t->string('author')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->boolean('is_published')->default(true);
            $t->string('seo_title')->nullable();
            $t->text('seo_description')->nullable();
            $t->timestamps();
        });

        Schema::create('media', function (Blueprint $t) {
            $t->id();
            $t->string('path')->unique();
            $t->string('name');
            $t->string('folder')->nullable();
            $t->string('mime')->nullable();
            $t->unsignedBigInteger('size')->nullable();
            $t->unsignedInteger('width')->nullable();
            $t->unsignedInteger('height')->nullable();
            $t->string('alt')->nullable();
            $t->string('caption')->nullable();
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->json('value')->nullable();
            $t->timestamps();
        });

        Schema::create('page_views', function (Blueprint $t) {
            $t->id();
            $t->string('path', 512)->index();
            $t->string('referrer_host')->nullable();
            $t->string('utm_source')->nullable();
            $t->string('utm_medium')->nullable();
            $t->string('utm_campaign')->nullable();
            $t->string('device', 16)->nullable();
            $t->string('visitor', 64)->nullable();
            $t->timestamp('created_at')->index();
        });

        Schema::create('contact_messages', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email');
            $t->string('company')->nullable();
            $t->string('topic')->nullable();
            $t->text('message');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['contact_messages', 'page_views', 'settings', 'media', 'posts', 'companies', 'pages'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
