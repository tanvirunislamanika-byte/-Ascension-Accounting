<?php

use App\Models\Service;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->unsignedInteger('sort_order')->default(0)->after('status');
        });

        // Backfill existing rows so ordering is stable (oldest first).
        // Keep it simple and deterministic: order by `id` asc => 1..N.
        if (Schema::hasTable('services')) {
            $services = Service::query()->orderBy('id')->get(['id']);
            $i = 1;
            foreach ($services as $service) {
                Service::query()->whereKey($service->id)->update(['sort_order' => $i]);
                $i++;
            }
        }
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
};

