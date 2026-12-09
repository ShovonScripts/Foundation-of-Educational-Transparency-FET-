<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('gallery_albums', function (Blueprint $table) {
            $table->uuid('uuid')->unique()->after('id');
        });

        $albums = DB::table('gallery_albums')->whereNull('uuid')->get();
        foreach ($albums as $album) {
            DB::table('gallery_albums')
                ->where('id', $album->id)
                ->update(['uuid' => (string) Str::uuid()]);
        }
    }

    public function down(): void
    {
        Schema::table('gallery_albums', function (Blueprint $table) {
            $table->dropColumn('uuid');
        });
    }
};
