<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('customer')->index();
            $table->string('phone', 30)->nullable();
            $table->boolean('is_active')->default(true);
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 60)->primary();
            $table->text('value')->nullable();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('summary', 300)->nullable();
            $table->text('body')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle', 300)->nullable();
            $table->string('image')->nullable();
            $table->string('image_url', 500)->nullable();
            $table->string('cta_label', 40)->nullable();
            $table->string('cta_url')->nullable();
            $table->string('cta2_label', 40)->nullable();
            $table->string('cta2_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('message', 300)->nullable();
            $table->string('type', 20)->default('notice');
            $table->string('link_url')->nullable();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('type', 20)->default('event');
            $table->string('summary', 300)->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at')->nullable();
            $table->string('location')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 40)->default('Market news');
            $table->string('excerpt', 300)->nullable();
            $table->longText('body');
            $table->string('image')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->string('review_note', 500)->nullable();
            $table->dateTime('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 40)->index();
            $table->string('tagline', 160)->nullable();
            $table->text('about')->nullable();
            $table->string('logo')->nullable();
            $table->string('cover')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('website')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status', 20)->default('pending')->index();
            $table->string('review_note', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 40)->index();
            $table->text('description')->nullable();
            $table->unsignedInteger('price_cents');
            $table->unsignedInteger('stock')->default(0);
            $table->string('image')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->string('review_note', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('specials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('description', 300)->nullable();
            $table->unsignedInteger('special_price_cents')->nullable();
            $table->string('image')->nullable();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('status', 20)->default('pending')->index();
            $table->string('review_note', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('album', 60)->default('Market');
            $table->string('caption', 160);
            $table->string('image')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->string('review_note', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('charities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('summary', 300)->nullable();
            $table->string('website')->nullable();
            $table->string('email')->nullable();
            $table->string('logo')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('ads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('advertiser')->nullable();
            $table->string('placement', 30)->index();
            $table->string('image')->nullable();
            $table->string('link_url')->nullable();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('clicks')->default(0);
            $table->timestamps();
        });

        Schema::create('trader_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('business_name');
            $table->string('category', 40);
            $table->string('product_type', 20);
            $table->text('description');
            $table->text('motivation')->nullable();
            $table->string('online_links', 500)->nullable();
            $table->string('alternate_name')->nullable();
            $table->string('alternate_phone', 30)->nullable();
            $table->json('photos')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->string('review_note', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('market_days', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->boolean('has_boot_sale')->default(false);
            $table->boolean('is_open')->default(true);
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('market_day_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->unsignedTinyInteger('extra_tables')->default(0);
            $table->unsignedInteger('amount_cents');
            $table->string('status', 20)->default('pending')->index();
            $table->string('payment_status', 20)->default('unpaid')->index();
            $table->string('proof_path')->nullable();
            $table->string('note', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('market_day_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 30);
            $table->string('notes', 500)->nullable();
            $table->unsignedInteger('total_cents');
            $table->timestamps();
        });

        // Each line has its own status, so every trader manages only their part of an order.
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('store_id')->constrained()->restrictOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->unsignedInteger('price_cents');
            $table->unsignedInteger('quantity');
            $table->string('status', 20)->default('new')->index();
            $table->timestamps();
        });

        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->dateTime('consented_at');
            $table->dateTime('unsubscribed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 30)->nullable();
            $table->string('topic', 40);
            $table->text('message');
            $table->boolean('is_handled')->default(false);
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 200);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['activity_logs', 'enquiries', 'subscribers', 'order_items', 'orders', 'bookings', 'market_days', 'trader_applications', 'ads', 'charities', 'gallery_images', 'specials', 'products', 'stores', 'posts', 'events', 'announcements', 'slides', 'pages', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn(['role', 'phone', 'is_active']);
        });
    }
};
