<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
            $table->string('location')->nullable()->after('role');
            $table->string('email')->nullable()->after('location');
            $table->string('phone', 40)->nullable()->after('email');
            $table->string('website')->nullable()->after('phone');
            $table->longText('about')->nullable()->after('bio');
            $table->json('skills')->nullable()->after('about');
            $table->json('experience')->nullable()->after('skills');
            $table->json('education')->nullable()->after('experience');
            $table->json('certifications')->nullable()->after('education');
            $table->string('cv_file')->nullable()->after('certifications');
        });

        // Give existing members a unique slug so their profile pages work straight away
        $used = [];
        foreach (DB::table('team_members')->orderBy('id')->get(['id', 'name']) as $row) {
            $base = Str::slug($row->name) ?: 'member';
            $slug = $base;
            for ($i = 2; in_array($slug, $used, true); $i++) {
                $slug = "{$base}-{$i}";
            }
            $used[] = $slug;
            DB::table('team_members')->where('id', $row->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'location', 'email', 'phone', 'website', 'about', 'skills', 'experience', 'education', 'certifications', 'cv_file']);
        });
    }
};
