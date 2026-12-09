<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id('id_role');
            $table->string('nama_role', 50);
            $table->string('slug', 20)->unique();
            $table->timestamps();
        });

        $now = now();
        DB::table('roles')->insert([
            ['nama_role' => 'Admin', 'slug' => 'admin', 'created_at' => $now, 'updated_at' => $now],
            ['nama_role' => 'Pelanggan', 'slug' => 'customer', 'created_at' => $now, 'updated_at' => $now],
        ]);

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('role')
                ->constrained('roles', 'id_role')->nullOnDelete();
        });

        foreach (DB::table('roles')->get() as $role) {
            DB::table('users')->where('role', $role->slug)->update(['role_id' => $role->id_role]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
        });
        Schema::dropIfExists('roles');
    }
};

