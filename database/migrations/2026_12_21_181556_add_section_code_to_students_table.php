<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('section_code', 10)->nullable()->after('course');
        });

        $demoSections = [
            ['10001', 'Alex Reyes', '101'],
            ['10002', 'Jamie Santos', '201'],
            ['10003', 'Sam Cruz', '101'],
            ['10004', 'Taylor Garcia', '201'],
        ];

        foreach ($demoSections as [$idNumber, $name, $sectionCode]) {
            DB::table('students')
                ->where('id_number', $idNumber)
                ->where('name', $name)
                ->whereNull('section_code')
                ->update(['section_code' => $sectionCode]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('section_code');
        });
    }
};
