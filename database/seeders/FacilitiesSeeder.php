<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Facility;
use Illuminate\Support\Facades\DB;

class FacilitiesSeeder extends Seeder
{
    /**
     * All Tanzania regions with hospitals and health centres.
     *
     * The 27 canonical Regional Referral Hospitals (MoH registry) are
     * included below under their correct region, using the exact names
     * provided by the project. Individual health centres and general
     * hospitals sit under the same region blocks.
     *
     * Facility types:
     *   regional_hospital  – main referral hospital for a region
     *   general_hospital   – secondary public hospital
     *   health_center      – primary-care centre
     */
    protected array $facilities = [

        // ═══════════════════════════════════════════════════════════════
        // DAR ES SALAAM  RRHs: Muhimbili · Mwananyamala · Amana (Temeke)
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Muhimbili National Hospital',                  'type' => 'regional_hospital', 'region' => 'Dar es Salaam', 'district' => 'Ilala',     'address' => 'Msingisi Street, Upanga, Ilala'],
        ['name' => 'Mwananyamala Regional Referral Hospital',      'type' => 'regional_hospital', 'region' => 'Dar es Salaam', 'district' => 'Kinondoni', 'address' => 'Mwananyamala Ward, Kinondoni'],
        ['name' => 'Amana Regional Referral Hospital',             'type' => 'regional_hospital', 'region' => 'Dar es Salaam', 'district' => 'Temeke',    'address' => 'Amana, Temeke'],
        ['name' => 'Temeke Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Dar es Salaam', 'district' => 'Temeke',    'address' => 'Temeke District, Dar es Salaam'],
        ['name' => 'Ukonga Municipal Hospital',                    'type' => 'general_hospital',  'region' => 'Dar es Salaam', 'district' => 'Ilala',     'address' => 'Ukonga, Ilala'],
        ['name' => 'Keko Municipal Hospital',                      'type' => 'general_hospital',  'region' => 'Dar es Salaam', 'district' => 'Temeke',    'address' => 'Keko, Temeke'],
        ['name' => 'Buguruni Health Centre',                       'type' => 'health_center',     'region' => 'Dar es Salaam', 'district' => 'Ilala',     'address' => 'Buguruni Ward'],
        ['name' => 'Mbagala Health Centre',                        'type' => 'health_center',     'region' => 'Dar es Salaam', 'district' => 'Temeke',    'address' => 'Mbagala Ward'],

        // ═══════════════════════════════════════════════════════════════
        // PWANI (Coast)  RRH: Benjamin Mkapa (Mkuranga)
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Benjamin Mkapa Hospital',                      'type' => 'regional_hospital', 'region' => 'Pwani',         'district' => 'Mkuranga',  'address' => 'Mkuranga, Pwani'],
        ['name' => 'Tumbi Regional Referral Hospital',              'type' => 'regional_hospital', 'region' => 'Pwani',         'district' => 'Mkuranga',  'address' => 'Tumbi Road, Mkuranga'],
        ['name' => 'Bagamoyo District Hospital',                    'type' => 'general_hospital',  'region' => 'Pwani',         'district' => 'Bagamoyo',  'address' => 'Bagamoyo Town'],

        // ═══════════════════════════════════════════════════════════════
        // ARUSHA  1 RRH: Arusha
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Arusha Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Arusha',        'district' => 'Arusha Urban', 'address' => 'Boma Road, Arusha'],
        ['name' => 'Mount Meru Regional Referral Hospital',        'type' => 'regional_hospital', 'region' => 'Arusha',        'district' => 'Arusha Rural', 'address' => 'Sekenke Road, Arusha'],
        ['name' => 'Arusha Lutheran Medical Centre',               'type' => 'general_hospital',  'region' => 'Arusha',        'district' => 'Arusha Urban', 'address' => 'WRGC+8H7, Sombetini'],
        ['name' => 'Northern Tanzania Health Centre',              'type' => 'health_center',     'region' => 'Arusha',        'district' => 'Arusha Urban', 'address' => 'Sombetini Ward'],

        // ═══════════════════════════════════════════════════════════════
        // KILIMANJARO  1 RRH: Kilimanjaro Christian Medical Centre
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Kilimanjaro Christian Medical Centre (KCMC)',  'type' => 'regional_hospital', 'region' => 'Kilimanjaro', 'district' => 'Moshi Urban', 'address' => 'Moshi'],
        ['name' => 'Mawenzi Regional Hospital',                    'type' => 'general_hospital',  'region' => 'Kilimanjaro', 'district' => 'Moshi Urban', 'address' => 'Mawenzi, Moshi'],
        ['name' => 'Same District Hospital',                       'type' => 'general_hospital',  'region' => 'Kilimanjaro', 'district' => 'Same',       'address' => 'Same Town'],

        // ═══════════════════════════════════════════════════════════════
        // DODOMA  1 RRH: Dodoma
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Dodoma Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Dodoma',       'district' => 'Dodoma Urban',  'address' => 'Chilonwa Street, Dodoma'],
        ['name' => 'Berega Mission Hospital',                      'type' => 'general_hospital',  'region' => 'Dodoma',       'district' => 'Berega',        'address' => 'Berega'],
        ['name' => 'Kondoa District Hospital',                     'type' => 'general_hospital',  'region' => 'Dodoma',       'district' => 'Kondoa',        'address' => 'Kondoa Town'],

        // ═══════════════════════════════════════════════════════════════
        // MANYARA  1 RRH: Manyara
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Manyara Regional Referral Hospital',           'type' => 'regional_hospital', 'region' => 'Manyara',      'district' => 'Babati',        'address' => 'Babati Town'],
        ['name' => 'Babati District Hospital',                     'type' => 'health_center',     'region' => 'Manyara',      'district' => 'Babati',        'address' => 'Babati Town'],

        // ═══════════════════════════════════════════════════════════════
        // TANGA  1 RRH: Bombo (Bombo Road, Tanga)
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Bombo Regional Referral Hospital',             'type' => 'regional_hospital', 'region' => 'Tanga',        'district' => 'Tanga Urban',   'address' => 'Bombo Road, Tanga'],
        ['name' => 'Bumbuli District Hospital',                     'type' => 'health_center',     'region' => 'Tanga',        'district' => 'Bumbuli',       'address' => 'Bumbuli'],

        // ═══════════════════════════════════════════════════════════════
        // MOROGORO  1 RRH: Morogoro
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Morogoro Regional Referral Hospital',          'type' => 'regional_hospital', 'region' => 'Morogoro',     'district' => 'Morogoro Urban', 'address' => 'Morogoro Town'],
        ['name' => 'St. Francis Referral Hospital (Ifakara)',      'type' => 'general_hospital',  'region' => 'Morogoro',     'district' => 'Ifakara',        'address' => 'Ifakara'],

        // ═══════════════════════════════════════════════════════════════
        // LINDI  1 RRH: Ligula
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Ligula Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Lindi',        'district' => 'Lindi Urban',    'address' => 'Lindi Town'],
        ['name' => 'Nachingwea District Hospital',                  'type' => 'health_center',     'region' => 'Lindi',        'district' => 'Nachingwea',     'address' => 'Nachingwea'],

        // ═══════════════════════════════════════════════════════════════
        // KIGOMA  1 RRH: Sokoine
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Sokoine Regional Referral Hospital',           'type' => 'regional_hospital', 'region' => 'Kigoma',       'district' => 'Kigoma Urban',   'address' => 'Kigoma Town'],
        ['name' => 'Bugarama Hospital',                            'type' => 'general_hospital',  'region' => 'Kigoma',       'district' => 'Kasulu',         'address' => 'Kasulu'],

        // ═══════════════════════════════════════════════════════════════
        // KAGERA  1 RRH: Bukoba
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Bukoba Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Kagera',       'district' => 'Bukoba Urban',   'address' => 'Bukoba Town'],
        ['name' => 'Rubya Hospital',                               'type' => 'general_hospital',  'region' => 'Kagera',       'district' => 'Muleba',         'address' => 'Rubya, Muleba'],

        // ═══════════════════════════════════════════════════════════════
        // MARA  1 RRH: Musoma
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Musoma Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Mara',         'district' => 'Musoma Urban',   'address' => 'Musoma Town'],
        ['name' => 'Serengeti District Hospital',                   'type' => 'health_center',     'region' => 'Mara',         'district' => 'Serengeti',      'address' => 'Seronera'],

        // ═══════════════════════════════════════════════════════════════
        // SIMIYU  1 RRH: Simiyu
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Simiyu Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Simiyu',       'district' => 'Bariadi',        'address' => 'Bariadi Town'],
        ['name' => 'Maswa District Hospital',                       'type' => 'health_center',     'region' => 'Simiyu',       'district' => 'Maswa',          'address' => 'Maswa'],

        // ═══════════════════════════════════════════════════════════════
        // SHINYANGA  1 RRH: Shinyanga
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Shinyanga Regional Referral Hospital',         'type' => 'regional_hospital', 'region' => 'Shinyanga',    'district' => 'Shinyanga Urban', 'address' => 'Mwanhuzi'],
        ['name' => 'Kahama District Hospital',                      'type' => 'general_hospital',  'region' => 'Shinyanga',    'district' => 'Kahama',         'address' => 'Kahama Town'],

        // ═══════════════════════════════════════════════════════════════
        // SINGIDA  1 RRH: Singida
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Singida Regional Referral Hospital',           'type' => 'regional_hospital', 'region' => 'Singida',      'district' => 'Singida Urban',  'address' => 'Singida Town'],
        ['name' => 'Mkalama District Hospital',                     'type' => 'health_center',     'region' => 'Singida',      'district' => 'Mkalama',        'address' => 'Mkalama'],

        // ═══════════════════════════════════════════════════════════════
        // GEITA  1 RRH: Geita
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Geita Regional Referral Hospital',             'type' => 'regional_hospital', 'region' => 'Geita',        'district' => 'Geita',          'address' => 'Geita Town'],
        ['name' => 'Nyamongo District Hospital',                   'type' => 'general_hospital',  'region' => 'Geita',        'district' => 'Nyamongo',       'address' => 'Nyamongo'],

        // ═══════════════════════════════════════════════════════════════
        // MWANZA  2 RRHs: Bugando + Sekou Toure (Bariadi / Simiyu)
        // Bugando MC is the main RRH for Mwanza; Sekou Toure serves
        // Bariadi / Simiyu corridor — keep under Mwanza as upstream
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Bugando Medical Centre',                       'type' => 'regional_hospital', 'region' => 'Mwanza',       'district' => 'Mwanza City',    'address' => 'Bugando, Mwanza'],
        ['name' => 'Sengerema District Hospital',                   'type' => 'general_hospital',  'region' => 'Mwanza',       'district' => 'Sengerema',      'address' => 'Sengerema'],
        ['name' => 'Mwanza City Council Hospital',                 'type' => 'health_center',     'region' => 'Mwanza',       'district' => 'Mwanza City',    'address' => 'Mwanza City'],
        ['name' => 'Shirati Health Centre',                        'type' => 'health_center',     'region' => 'Mwanza',       'district' => 'Magu',           'address' => 'Shirati'],

        // ═══════════════════════════════════════════════════════════════
        // IRINGA  1 RRH: Iringa
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Iringa Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Iringa',       'district' => 'Iringa Urban',   'address' => 'Boma Area, Iringa'],
        ['name' => 'Mufindi District Hospital',                    'type' => 'health_center',     'region' => 'Iringa',       'district' => 'Mufindi',         'address' => 'Mufindi'],

        // ═══════════════════════════════════════════════════════════════
        // MBEYA  1 RRH: Mbeya
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Mbeya Regional Referral Hospital',             'type' => 'regional_hospital', 'region' => 'Mbeya',        'district' => 'Mbeya Urban',    'address' => 'Mbalizi Road, Mbeya'],
        ['name' => 'Mbeya Zonal Referral Hospital',                'type' => 'referral_hospital', 'region' => 'Mbeya',        'district' => 'Mbeya Urban',    'address' => 'Mbalizi Road'],
        ['name' => 'Ileje District Hospital',                       'type' => 'health_center',     'region' => 'Mbeya',        'district' => 'Ileje',           'address' => 'Ileje'],

        // ═══════════════════════════════════════════════════════════════
        // MTWARA  1 RRH: Mtwara
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Mtwara Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Mtwara',       'district' => 'Mtwara Urban',    'address' => 'Mtwara Town'],
        ['name' => 'Newala District Hospital',                      'type' => 'health_center',     'region' => 'Mtwara',       'district' => 'Newala',          'address' => 'Newala'],

        // ═══════════════════════════════════════════════════════════════
        // NJOMBE  1 RRH: Njombe
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Njombe Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Njombe',       'district' => 'Njombe Urban',    'address' => 'Njombe Town'],
        ['name' => 'Wangingombe District Hospital',                'type' => 'health_center',     'region' => 'Njombe',       'district' => 'Wangingombe',     'address' => 'Wangingombe'],

        // ═══════════════════════════════════════════════════════════════
        // RUKWA  1 RRH: Rukwa
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Rukwa Regional Referral Hospital',             'type' => 'regional_hospital', 'region' => 'Rukwa',        'district' => 'Sumbawanga',      'address' => 'Sumbawanga Town'],
        ['name' => 'Sumbawanga District Hospital',                  'type' => 'general_hospital',  'region' => 'Rukwa',        'district' => 'Sumbawanga',      'address' => 'Sumbawanga'],

        // ═══════════════════════════════════════════════════════════════
        // KATAVI  1 RRH: Katavi
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Katavi Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Katavi',       'district' => 'Mpanda',          'address' => 'Mpanda Town'],

        // ═══════════════════════════════════════════════════════════════
        // RUVUMA  1 RRH: Ruvuma (Songea)   ← Kigoma RRC listed below
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Ruvuma Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Ruvuma',       'district' => 'Songea Urban',    'address' => 'Songea Town'],
        ['name' => 'Tunduru District Hospital',                     'type' => 'health_center',     'region' => 'Ruvuma',       'district' => 'Tunduru',         'address' => 'Tunduru'],

        // ═══════════════════════════════════════════════════════════════
        // KIGOMA  1 RRH: Kigoma
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Kigoma Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Kigoma',       'district' => 'Kigoma Urban',    'address' => 'Kigoma Town'],

        // ═══════════════════════════════════════════════════════════════
        // TABORA  1 RRH: Tabora
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Tabora Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Tabora',       'district' => 'Tabora Urban',    'address' => 'Tabora Town'],
        ['name' => 'Nzega District Hospital',                      'type' => 'general_hospital',  'region' => 'Tabora',       'district' => 'Nzega',           'address' => 'Nzega'],

        // ═══════════════════════════════════════════════════════════════
        // SONGWE  1 RRH: Songwe (Mbeya Rural area)
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Songwe Regional Referral Hospital',            'type' => 'regional_hospital', 'region' => 'Songwe',       'district' => 'Mbeya Rural',     'address' => 'Mbeya Town'],
        ['name' => 'Mbozi District Hospital',                      'type' => 'general_hospital',  'region' => 'Songwe',       'district' => 'Mbozi',           'address' => 'Mbozi'],

        // ═══════════════════════════════════════════════════════════════
        // ZANZIBAR – Pemba North (Kaskazini Pemba)  RRH: Chake Chake
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Pemba Regional Hospital - Chake Chake',        'type' => 'regional_hospital', 'region' => 'Pemba North',  'district' => 'Chake Chake',     'address' => 'Chake Chake, Pemba'],
        ['name' => 'Wete District Hospital',                       'type' => 'health_center',     'region' => 'Pemba North',  'district' => 'Wete',             'address' => 'Wete, Pemba'],

        // ═══════════════════════════════════════════════════════════════
        // ZANZIBAR – Pemba South (Kusini Pemba)  RRH: Mkoani
        // ═══════════════════════════════════════════════════════════════
        ['name' => 'Pemba South Regional Hospital - Mkoani',       'type' => 'regional_hospital', 'region' => 'Pemba South',  'district' => 'Mkoani',          'address' => 'Mkoani, Pemba'],
        ['name' => 'Chake Chake District Hospital',                 'type' => 'health_center',     'region' => 'Pemba South',  'district' => 'Chake Chake',     'address' => 'Chake Chake'],
    ];

    public function run(): void
    {
        $existing = Facility::query()
            ->select(['name', 'region'])
            ->get()
            ->keyBy(fn($f) => strtolower($f->name.'|'.$f->region));

        $rows = [];
        foreach ($this->facilities as $f) {
            $key = strtolower($f['name'].'|'.$f['region']);
            if ($existing->has($key)) {
                continue;
            }
            $rows[] = $f;
        }

        if ($rows !== []) {
            Facility::insert($rows);
        }
    }
}
