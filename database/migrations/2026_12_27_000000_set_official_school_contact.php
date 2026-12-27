<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('school_profiles')->update([
            'address' => 'Jl. Gelora Pemuda Pedan, Klaten, Jawa Tengah',
            'phone' => '(0272) 897460',
            'email' => 'smpnegerisatupedan@gmail.com',
        ]);
    }
};
