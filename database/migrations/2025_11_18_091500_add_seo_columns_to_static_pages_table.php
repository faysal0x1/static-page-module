<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('static_pages', function (Blueprint $table) {
            $table->string('meta_title')->nullable()->after('content');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->text('meta_keywords')->nullable()->after('meta_description');
            $table->string('canonical_url')->nullable()->after('meta_keywords');
            $table->string('robots')->default('index, follow')->after('canonical_url');
            $table->string('og_title')->nullable()->after('robots');
            $table->text('og_description')->nullable()->after('og_title');
            $table->string('og_type')->default('website')->after('og_description');
            $table->string('og_url')->nullable()->after('og_type');
            $table->string('og_image')->nullable()->after('og_url');
            $table->string('og_image_url')->nullable()->after('og_image');
            $table->string('og_image_alt')->nullable()->after('og_image_url');
            $table->string('og_site_name')->nullable()->after('og_image_alt');
            $table->string('twitter_card')->default('summary_large_image')->after('og_site_name');
            $table->string('twitter_title')->nullable()->after('twitter_card');
            $table->text('twitter_description')->nullable()->after('twitter_title');
            $table->string('twitter_image')->nullable()->after('twitter_description');
            $table->string('twitter_image_url')->nullable()->after('twitter_image');
            $table->string('twitter_site')->nullable()->after('twitter_image_url');
            $table->string('twitter_creator')->nullable()->after('twitter_site');
            $table->text('schema_markup')->nullable()->after('twitter_creator');
        });
    }

    public function down(): void
    {
        Schema::table('static_pages', function (Blueprint $table) {
            $table->dropColumn([
                'meta_title',
                'meta_description',
                'meta_keywords',
                'canonical_url',
                'robots',
                'og_title',
                'og_description',
                'og_type',
                'og_url',
                'og_image',
                'og_image_url',
                'og_image_alt',
                'og_site_name',
                'twitter_card',
                'twitter_title',
                'twitter_description',
                'twitter_image',
                'twitter_image_url',
                'twitter_site',
                'twitter_creator',
                'schema_markup',
            ]);
        });
    }
};


