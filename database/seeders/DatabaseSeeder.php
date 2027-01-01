<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tables=['users','animals','care_records','rescue_reports','foster_records','adoption_applications','donation_campaigns','donations'];
        if (!in_array(DB::connection()->getDriverName(),['mysql','mariadb'],true))
            throw new RuntimeException('PAWCARE demo seeding requires MySQL or MariaDB.');
        foreach ($tables as $table) {
            if (DB::table($table)->exists()) {
                $this->command?->warn('PAWCARE already contains records. Skipping seeding; do not import or seed twice.');
                return;
            }
        }
        $source=file_get_contents(database_path('pawcare.sql'));
        if ($source===false) throw new RuntimeException('Missing database/pawcare.sql.');
        $start=strpos($source,'-- BEGIN PAWCARE DEMO DATA');
        $end=strpos($source,'-- END PAWCARE DEMO DATA');
        if ($start===false || $end===false || $end<=$start) throw new RuntimeException('Missing demo data markers.');
        $section=substr($source,$start,$end-$start);
        DB::transaction(function () use ($tables,$section) {
            foreach ($tables as $table) {
                $pattern='/^INSERT INTO `'.preg_quote($table,'/').'`[^\n]* VALUES\R.*?;(?=\R|$)/ms';
                if (!preg_match($pattern,$section,$match)) throw new RuntimeException('Missing demo rows for '.$table);
                DB::unprepared($match[0]);
            }
        });
    }
}
