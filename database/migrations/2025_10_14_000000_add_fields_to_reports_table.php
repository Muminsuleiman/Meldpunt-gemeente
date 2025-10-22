<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('status')->constrained()->onDelete('set null');
            $table->string('reporter_name')->after('description');
            $table->string('reporter_email')->after('reporter_name');
            $table->string('address')->nullable()->after('reporter_email');
            $table->decimal('latitude', 10, 8)->nullable()->after('address');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
            $table->string('image_path')->nullable()->after('longitude');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['category_id', 'reporter_name', 'reporter_email', 'address', 'latitude', 'longitude', 'image_path']);
        });
    }
};
