<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Additive migration. Existing numeric PKs, relationships and records remain unchanged.
        if (!Schema::hasColumn('animals','animal_code')) {
            Schema::table('animals', function (Blueprint $table) {
                $table->string('animal_code', 20)->nullable()->unique();
            });
        }
        // Stable species-specific numbering for the existing catalogue, by original numeric ID.
        $prefixes = ['Cat'=>'c', 'Dog'=>'d', 'Rabbit'=>'r', 'Other'=>'o'];
        $counters = ['c'=>0,'d'=>0,'r'=>0,'o'=>0];
        foreach (DB::table('animals')->whereNotNull('animal_code')->pluck('animal_code') as $code) {
            if (preg_match('/^([cdro])(\d+)$/i', (string)$code, $parts)) {
                $prefix = strtolower($parts[1]); $counters[$prefix] = max($counters[$prefix], (int)$parts[2]);
            }
        }
        DB::table('animals')->orderBy('id')->whereNull('animal_code')->chunkById(200, function($animals) use (&$counters,$prefixes) {
            foreach ($animals as $animal) {
                $prefix = $prefixes[$animal->type] ?? 'o';
                $code = $prefix.str_pad((string)++$counters[$prefix], 3, '0', STR_PAD_LEFT);
                DB::table('animals')->where('id',$animal->id)->update(['animal_code'=>$code]);
            }
        });
        // An existing approved application is authoritative; preserve any recorded adoption date.
        DB::table('animals')->whereIn('id', DB::table('adoption_applications')->where('status','Approved')->select('animal_id'))->update(['adoption_status'=>'Adopted']);
        if (!Schema::hasColumn('rescue_reports','animal_id')) {
            Schema::table('rescue_reports', function (Blueprint $table) {
                $table->foreignId('animal_id')->nullable()->constrained('animals')->nullOnDelete();
            });
        }
        foreach (['users'=>'name','rescue_reports'=>'reporter_name','adoption_applications'=>'applicant_name','donations'=>'donor_name'] as $name=>$legacy) {
            if (!Schema::hasColumn($name,'first_name')) Schema::table($name, function (Blueprint $table) {
                $table->string('first_name',100)->nullable();
            });
            if (!Schema::hasColumn($name,'last_name')) Schema::table($name, function (Blueprint $table) {
                $table->string('last_name',100)->nullable();
            });
            // Preserve legacy full names exactly; don't invent surnames.
            DB::table($name)->whereNull('first_name')->update(['first_name'=>DB::raw($legacy)]);
        }
        if (!Schema::hasColumn('users','email')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('email',191)->nullable()->unique();
            });
        }
        if (!Schema::hasColumn('users','google_subject')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('google_subject',191)->nullable()->unique();
            });
        }
    }

    public function down(): void
    {
        // Rolling back removes the newly added catalogue codes and account linkage, not old records.
        Schema::table('rescue_reports', fn (Blueprint $table) => $table->dropConstrainedForeignId('animal_id'));
        Schema::table('animals', function (Blueprint $table) {
            $table->dropUnique(['animal_code']); $table->dropColumn('animal_code');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['email']); $table->dropUnique(['google_subject']);
            $table->dropColumn(['email','google_subject']);
        });
        foreach (['users','rescue_reports','adoption_applications','donations'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropColumn(['first_name','last_name']));
        }
    }
};
