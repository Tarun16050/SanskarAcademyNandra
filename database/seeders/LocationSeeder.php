<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\District;
use App\Models\State;
use App\Models\SubDistrict;
use App\Models\Village;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use OpenSpout\Reader\XLSX\Reader;
use RuntimeException;

/**
 * Imports India's states, Madhya Pradesh districts and sub-districts (tehsils), and the
 * villages of Dhar, Khargone and Khandwa from the LGD Excel exports in the info/ folder.
 *
 * Safe to run more than once: records are matched (states/districts/sub-districts by name,
 * villages by village code) and updated instead of duplicated.
 *
 *   php artisan db:seed --class=LocationSeeder
 */
class LocationSeeder extends Seeder
{
    /** LGD state code of Madhya Pradesh; the district and sub-district files are MP only. */
    private const MP_STATE_CODE = '23';

    private const STATES_FILE = 'info/All_StateofIndia.xlsx';

    private const DISTRICTS_FILE = 'info/Districtof_mp_state.xlsx';

    private const SUB_DISTRICTS_FILE = 'info/Sub_Districtof_mp_State.xlsx';

    private const VILLAGE_FILES = [
        'info/Villageof_dhar_District.xlsx',
        'info/Villageof_khargone_District_.xlsx',
        'info/Villageof_khandwa_District.xlsx',
    ];

    public function run(): void
    {
        DB::transaction(function () {
            $india = Country::firstOrCreate(
                ['name' => 'India'],
                ['country_code' => 'IND', 'country_short_name' => 'IN'],
            );

            $mp = $this->seedStates($india);
            $districtIds = $this->seedDistricts($mp);
            $subDistrictIds = $this->seedSubDistricts($districtIds);
            $this->seedVillages($districtIds, $subDistrictIds);
        });
    }

    private function seedStates(Country $india): State
    {
        // Columns: S.No. | State Code | Version | Name (English) | Name (Local) | Census 2001 | Census 2011 | State/UT
        $count = 0;
        foreach ($this->rows(self::STATES_FILE) as $row) {
            State::updateOrCreate(
                ['country_id' => $india->id, 'name' => $this->text($row[3])],
                ['state_code' => $this->text($row[1])],
            );
            $count++;
        }
        $this->command?->info("States: {$count}");

        return State::where('country_id', $india->id)->where('state_code', self::MP_STATE_CODE)->firstOrFail();
    }

    /** @return array<string, int> district code => district id */
    private function seedDistricts(State $mp): array
    {
        // Columns: S.No. | District Code | Version | Name (English) | Name (Local) | Census 2001 | Census 2011
        $ids = [];
        foreach ($this->rows(self::DISTRICTS_FILE) as $row) {
            $code = $this->text($row[1]);
            $ids[$code] = District::updateOrCreate(
                ['state_id' => $mp->id, 'name' => $this->text($row[3])],
                ['district_code' => $code],
            )->id;
        }
        $this->command?->info('Districts (Madhya Pradesh): ' . count($ids));

        return $ids;
    }

    /**
     * @param  array<string, int>  $districtIds
     * @return array<string, int> sub-district code => sub-district id
     */
    private function seedSubDistricts(array $districtIds): array
    {
        // Columns: S.No. | District Code | District Name | Sub-district Code | Version | Name (English) | Name (Local) | Census 2001 | Census 2011
        $ids = [];
        foreach ($this->rows(self::SUB_DISTRICTS_FILE) as $row) {
            $districtCode = $this->text($row[1]);
            if (! isset($districtIds[$districtCode])) {
                $this->command?->warn("Sub-district '{$this->text($row[5])}' skipped: district code {$districtCode} not found.");

                continue;
            }
            $code = $this->text($row[3]);
            $ids[$code] = SubDistrict::updateOrCreate(
                ['district_id' => $districtIds[$districtCode], 'name' => $this->text($row[5])],
                ['sub_district_code' => $code],
            )->id;
        }
        $this->command?->info('Sub-districts (Madhya Pradesh): ' . count($ids));

        return $ids;
    }

    /**
     * @param  array<string, int>  $districtIds
     * @param  array<string, int>  $subDistrictIds
     */
    private function seedVillages(array $districtIds, array $subDistrictIds): void
    {
        // Columns: S.No. | State Code | State Name | District Code | District Name | Sub-District Code | Sub-District Name
        //          | Village Code | Version | Name (English) | Name (Local) | Category | Status | Census 2001 | Census 2011 | Remark
        foreach (self::VILLAGE_FILES as $file) {
            $batch = [];
            foreach ($this->rows($file) as $row) {
                $subCode = $this->text($row[5]);

                // A tehsil missing from the sub-district file is created from the village row itself.
                if (! isset($subDistrictIds[$subCode])) {
                    $districtCode = $this->text($row[3]);
                    if (! isset($districtIds[$districtCode])) {
                        throw new RuntimeException("{$file}: district code {$districtCode} not found.");
                    }
                    $subDistrictIds[$subCode] = SubDistrict::updateOrCreate(
                        ['district_id' => $districtIds[$districtCode], 'name' => $this->text($row[6])],
                        ['sub_district_code' => $subCode],
                    )->id;
                }

                $batch[] = [
                    'sub_district_id' => $subDistrictIds[$subCode],
                    'name' => $this->text($row[9]),
                    'village_code' => $this->text($row[7]),
                ];
            }

            // Insert new villages and update existing ones, matched on the unique village code.
            foreach (array_chunk($batch, 500) as $chunk) {
                Village::upsert($chunk, ['village_code'], ['sub_district_id', 'name']);
            }
            $this->command?->info('Villages from ' . basename($file) . ': ' . count($batch));
        }
    }

    /**
     * Data rows of the first sheet: skips the title row and the header row, and blank rows.
     *
     * @return \Generator<int, array<int, mixed>>
     */
    private function rows(string $relativePath): \Generator
    {
        $path = base_path($relativePath);
        if (! is_file($path)) {
            throw new RuntimeException("Data file not found: {$relativePath}");
        }

        $reader = new Reader();
        $reader->open($path);
        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                foreach ($sheet->getRowIterator() as $index => $row) {
                    $cells = $row->toArray();
                    if ($index <= 2 || $this->text($cells[0] ?? '') === '') {
                        continue;
                    }
                    yield $cells;
                }
                break; // first sheet only
            }
        } finally {
            $reader->close();
        }
    }

    private function text(mixed $value): string
    {
        return trim((string) $value);
    }
}
