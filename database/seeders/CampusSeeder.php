<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\Campus;
use Illuminate\Support\Facades\DB;

class CampusSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks to allow truncation
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Campus::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Get region IDs
        $nairobi = Region::where('name', 'Nairobi')->first();
        $central = Region::where('name', 'Central')->first();
        $riftValley = Region::where('name', 'Rift Valley')->first();
        $western = Region::where('name', 'Western')->first();
        $eastern = Region::where('name', 'Eastern')->first();
        $coast = Region::where('name', 'Coast')->first();
        $nyanza = Region::where('name', 'Nyanza')->first();

        // ==================== NAIROBI REGION (30 institutions) ====================
        $nairobiCampuses = [
            // Universities
            ['code' => 'UON', 'name' => 'University of Nairobi'],
            ['code' => 'KU', 'name' => 'Kenyatta University'],
            ['code' => 'STRATH', 'name' => 'Strathmore University'],
            ['code' => 'DAYSTAR', 'name' => 'Daystar University'],
            ['code' => 'CUEA', 'name' => 'Catholic University of Eastern Africa'],
            ['code' => 'USIU', 'name' => 'United States International University - Africa'],
            ['code' => 'ANU', 'name' => 'Africa Nazarene University'],
            ['code' => 'PAC', 'name' => 'Pan Africa Christian University'],
            ['code' => 'KCA', 'name' => 'KCA University'],
            ['code' => 'MMU', 'name' => 'Multimedia University of Kenya'],
            ['code' => 'TUK', 'name' => 'Technical University of Kenya'],
            ['code' => 'KEMU', 'name' => 'Kenya Methodist University'],
            ['code' => 'PUEA', 'name' => 'Presbyterian University of East Africa'],
            ['code' => 'SPU', 'name' => 'St. Paul\'s University'],
            ['code' => 'TEAU', 'name' => 'East African University'],
            ['code' => 'UON-KIKUYU', 'name' => 'University of Nairobi - Kikuyu Campus'],
            ['code' => 'KU-CBD', 'name' => 'Kenyatta University - CBD Campus'],
            ['code' => 'KCA-RUIRU', 'name' => 'KCA University - Ruiru Campus'],

            // Colleges
            ['code' => 'KCAU', 'name' => 'Kenya College of Accountancy'],
            ['code' => 'KIM', 'name' => 'Kenya Institute of Management'],
            ['code' => 'KSL', 'name' => 'Kenya School of Law'],
            ['code' => 'KIMC', 'name' => 'Kenya Institute of Mass Communication'],
            ['code' => 'NIBS', 'name' => 'Nairobi Institute of Business Studies'],

            // Technical Institutes
            ['code' => 'NTTI', 'name' => 'Nairobi Technical Training Institute'],
            ['code' => 'RTI', 'name' => 'Railway Training Institute'],
            ['code' => 'ECT', 'name' => 'Eastlands College of Technology'],

            // Medical Training
            ['code' => 'KMTC-NRB', 'name' => 'Kenya Medical Training College - Nairobi'],
            ['code' => 'KMTC-NRB-MAIN', 'name' => 'KMTC Nairobi - Main Campus'],
            ['code' => 'KMTC-NRB-WEST', 'name' => 'KMTC Nairobi - Westlands'],
        ];

        foreach ($nairobiCampuses as $campus) {
            Campus::create([
                'region_id' => $nairobi->id,
                'code' => $campus['code'],
                'name' => $campus['name'],
                'is_active' => true
            ]);
        }

        // ==================== CENTRAL REGION (25 institutions) ====================
        $centralCampuses = [
            // Universities
            ['code' => 'DKUT', 'name' => 'Dedan Kimathi University of Technology'],
            ['code' => 'KARU', 'name' => 'Karatina University'],
            ['code' => 'MUT', 'name' => 'Murang\'a University of Technology'],
            ['code' => 'KYU', 'name' => 'Kirinyaga University'],
            ['code' => 'CHUKA', 'name' => 'Chuka University'],
            ['code' => 'LU', 'name' => 'Laikipia University'],
            ['code' => 'TUC', 'name' => 'Tharaka University'],
            ['code' => 'MKU', 'name' => 'Mount Kenya University'],
            ['code' => 'MKU-NYERI', 'name' => 'Mount Kenya University - Nyeri Campus'],
            ['code' => 'MKU-THIKA', 'name' => 'Mount Kenya University - Thika Campus'],
            ['code' => 'CHUKA-MERU', 'name' => 'Chuka University - Meru Campus'],

            // Technical Institutes
            ['code' => 'NNP', 'name' => 'Nyeri National Polytechnic'],
            ['code' => 'MTC', 'name' => 'Murang\'a Technical College'],
            ['code' => 'KTI', 'name' => 'Karatina Technical Institute'],
            ['code' => 'KIST', 'name' => 'Kiambu Institute of Science and Technology'],
            ['code' => 'TTTI', 'name' => 'Thika Technical Training Institute'],

            // Medical Training
            ['code' => 'KMTC-NYI', 'name' => 'Kenya Medical Training College - Nyeri'],
            ['code' => 'KMTC-THK', 'name' => 'Kenya Medical Training College - Thika'],
            ['code' => 'KMTC-MUR', 'name' => 'Kenya Medical Training College - Murang\'a'],
            ['code' => 'KMTC-KIRINYAGA', 'name' => 'Kenya Medical Training College - Kirinyaga'],
            ['code' => 'KMTC-EMBU', 'name' => 'Kenya Medical Training College - Embu'],
            ['code' => 'KMTC-MERU', 'name' => 'Kenya Medical Training College - Meru'],
            ['code' => 'KMTC-CHUKA', 'name' => 'Kenya Medical Training College - Chuka'],
            ['code' => 'KMTC-KARATINA', 'name' => 'Kenya Medical Training College - Karatina'],
            ['code' => 'KMTC-OLKALOU', 'name' => 'Kenya Medical Training College - Ol Kalou'],
        ];

        foreach ($centralCampuses as $campus) {
            Campus::create([
                'region_id' => $central->id,
                'code' => $campus['code'],
                'name' => $campus['name'],
                'is_active' => true
            ]);
        }

        // ==================== RIFT VALLEY REGION (35 institutions) ====================
        $riftValleyCampuses = [
            // Universities
            ['code' => 'MU', 'name' => 'Moi University'],
            ['code' => 'EU', 'name' => 'Egerton University'],
            ['code' => 'KABU', 'name' => 'Kabarak University'],
            ['code' => 'UOE', 'name' => 'University of Eldoret'],
            ['code' => 'KSU', 'name' => 'Kisii University'],
            ['code' => 'MMARAU', 'name' => 'Maasai Mara University'],
            ['code' => 'RU', 'name' => 'Rongo University'],
            ['code' => 'ALU', 'name' => 'Alupe University'],
            ['code' => 'UOE-MAIN', 'name' => 'University of Eldoret - Main Campus'],
            ['code' => 'KABU-NAK', 'name' => 'Kabarak University - Nakuru Campus'],
            ['code' => 'MKU-ELD', 'name' => 'Mount Kenya University - Eldoret Campus'],
            ['code' => 'KSU-KISII', 'name' => 'Kisii University - Main Campus'],
            ['code' => 'MMARAU-NAROK', 'name' => 'Maasai Mara University - Narok Campus'],

            // Technical Institutes
            ['code' => 'NNP-RV', 'name' => 'Nakuru National Polytechnic'],
            ['code' => 'ENP', 'name' => 'Eldoret National Polytechnic'],
            ['code' => 'RVTTI', 'name' => 'Rift Valley Technical Training Institute'],
            ['code' => 'KTC', 'name' => 'Kericho Technical College'],
            ['code' => 'KTI-RV', 'name' => 'Kapenguria Technical Institute'],
            ['code' => 'KNP', 'name' => 'Kitale National Polytechnic'],
            ['code' => 'KAPSABET', 'name' => 'Kapsabet Technical Institute'],
            ['code' => 'ITEN', 'name' => 'Iten Technical Institute'],
            ['code' => 'LOITOKTOK', 'name' => 'Loitoktok Technical Institute'],

            // Medical Training
            ['code' => 'KMTC-NKU', 'name' => 'Kenya Medical Training College - Nakuru'],
            ['code' => 'KMTC-ELD', 'name' => 'Kenya Medical Training College - Eldoret'],
            ['code' => 'KMTC-KSI', 'name' => 'Kenya Medical Training College - Kisii'],
            ['code' => 'KMTC-KER', 'name' => 'Kenya Medical Training College - Kericho'],
            ['code' => 'KMTC-KAP', 'name' => 'Kenya Medical Training College - Kapenguria'],
            ['code' => 'KMTC-KIT', 'name' => 'Kenya Medical Training College - Kitale'],
            ['code' => 'KMTC-BAR', 'name' => 'Kenya Medical Training College - Baringo'],
            ['code' => 'KMTC-NAROK', 'name' => 'Kenya Medical Training College - Narok'],
            ['code' => 'KMTC-BOMET', 'name' => 'Kenya Medical Training College - Bomet'],
            ['code' => 'KMTC-TENWEK', 'name' => 'Kenya Medical Training College - Tenwek'],
            ['code' => 'KMTC-MOLO', 'name' => 'Kenya Medical Training College - Molo'],
            ['code' => 'KMTC-NANDI', 'name' => 'Kenya Medical Training College - Nandi Hills'],
        ];

        foreach ($riftValleyCampuses as $campus) {
            Campus::create([
                'region_id' => $riftValley->id,
                'code' => $campus['code'],
                'name' => $campus['name'],
                'is_active' => true
            ]);
        }

        // ==================== WESTERN REGION (20 institutions) ====================
        $westernCampuses = [
            // Universities
            ['code' => 'MMUST', 'name' => 'Masinde Muliro University of Science and Technology'],
            ['code' => 'KIBU', 'name' => 'Kibabii University'],
            ['code' => 'MMUST-KAK', 'name' => 'Masinde Muliro University - Kakamega Campus'],
            ['code' => 'KIBU-BGM', 'name' => 'Kibabii University - Bungoma Campus'],

            // Technical Institutes
            ['code' => 'KNP-W', 'name' => 'Kisumu National Polytechnic'],
            ['code' => 'KAKNP', 'name' => 'Kakamega National Polytechnic'],
            ['code' => 'SNP', 'name' => 'Sigalagala National Polytechnic'],
            ['code' => 'BAC', 'name' => 'Bukura Agricultural College'],
            ['code' => 'RIAT', 'name' => 'Ramogi Institute of Advanced Technology'],
            ['code' => 'BUNGOMA', 'name' => 'Bungoma Technical Institute'],
            ['code' => 'BUSIA', 'name' => 'Busia Technical Institute'],

            // Medical Training
            ['code' => 'KMTC-KKG', 'name' => 'Kenya Medical Training College - Kakamega'],
            ['code' => 'KMTC-KSM-W', 'name' => 'Kenya Medical Training College - Kisumu'],
            ['code' => 'KMTC-BGM', 'name' => 'Kenya Medical Training College - Bungoma'],
            ['code' => 'KMTC-BUS', 'name' => 'Kenya Medical Training College - Busia'],
            ['code' => 'KMTC-VIH', 'name' => 'Kenya Medical Training College - Vihiga'],
            ['code' => 'KMTC-MUMIAS', 'name' => 'Kenya Medical Training College - Mumias'],
            ['code' => 'KMTC-SIAYA', 'name' => 'Kenya Medical Training College - Siaya'],
            ['code' => 'KMTC-MIGORI', 'name' => 'Kenya Medical Training College - Migori'],
            ['code' => 'KMTC-HOMA-BAY', 'name' => 'Kenya Medical Training College - Homa Bay'],
        ];

        foreach ($westernCampuses as $campus) {
            Campus::create([
                'region_id' => $western->id,
                'code' => $campus['code'],
                'name' => $campus['name'],
                'is_active' => true
            ]);
        }

        // ==================== EASTERN REGION (18 institutions) ====================
        $easternCampuses = [
            // Universities
            ['code' => 'MUST', 'name' => 'Meru University of Science and Technology'],
            ['code' => 'SEKU', 'name' => 'South Eastern Kenya University'],
            ['code' => 'MKU-E', 'name' => 'Machakos University'],
            ['code' => 'KIU', 'name' => 'Kitui University'],
            ['code' => 'EU-E', 'name' => 'Embu University'],
            ['code' => 'SEKU-KITUI', 'name' => 'South Eastern Kenya University - Kitui Campus'],
            ['code' => 'MUST-MERU', 'name' => 'Meru University - Meru Town Campus'],

            // Technical Institutes
            ['code' => 'MNP', 'name' => 'Meru National Polytechnic'],
            ['code' => 'MTI', 'name' => 'Machakos Technical Institute'],
            ['code' => 'KITUI-TECH', 'name' => 'Kitui Technical Institute'],
            ['code' => 'EMBU-TECH', 'name' => 'Embu Technical Institute'],

            // Medical Training
            ['code' => 'KMTC-MKS', 'name' => 'Kenya Medical Training College - Machakos'],
            ['code' => 'KMTC-MRU', 'name' => 'Kenya Medical Training College - Meru'],
            ['code' => 'KMTC-KITUI', 'name' => 'Kenya Medical Training College - Kitui'],
            ['code' => 'KMTC-EMBU-E', 'name' => 'Kenya Medical Training College - Embu'],
            ['code' => 'KMTC-MWALA', 'name' => 'Kenya Medical Training College - Mwala'],
            ['code' => 'KMTC-KANGUNDO', 'name' => 'Kenya Medical Training College - Kangundo'],
            ['code' => 'KMTC-MBOONI', 'name' => 'Kenya Medical Training College - Mbooni'],
        ];

        foreach ($easternCampuses as $campus) {
            Campus::create([
                'region_id' => $eastern->id,
                'code' => $campus['code'],
                'name' => $campus['name'],
                'is_active' => true
            ]);
        }

        // ==================== COAST REGION (15 institutions) ====================
        $coastCampuses = [
            // Universities
            ['code' => 'TUM', 'name' => 'Technical University of Mombasa'],
            ['code' => 'PU', 'name' => 'Pwani University'],
            ['code' => 'TTU', 'name' => 'Taita Taveta University'],
            ['code' => 'PU-KILIFI', 'name' => 'Pwani University - Kilifi Campus'],
            ['code' => 'TUM-MTWAPA', 'name' => 'Technical University of Mombasa - Mtwapa Campus'],

            // Technical Institutes
            ['code' => 'MNP-C', 'name' => 'Mombasa National Polytechnic'],
            ['code' => 'CIT', 'name' => 'Coast Institute of Technology'],
            ['code' => 'BANDARI', 'name' => 'Bandari College'],
            ['code' => 'KWALE-TECH', 'name' => 'Kwale Technical Institute'],

            // Medical Training
            ['code' => 'KMTC-MSA', 'name' => 'Kenya Medical Training College - Mombasa'],
            ['code' => 'KMTC-KIL', 'name' => 'Kenya Medical Training College - Kilifi'],
            ['code' => 'KMTC-KWA', 'name' => 'Kenya Medical Training College - Kwale'],
            ['code' => 'KMTC-TTA', 'name' => 'Kenya Medical Training College - Taita Taveta'],
            ['code' => 'KMTC-MALINDI', 'name' => 'Kenya Medical Training College - Malindi'],
            ['code' => 'KMTC-LAMU', 'name' => 'Kenya Medical Training College - Lamu'],
        ];

        foreach ($coastCampuses as $campus) {
            Campus::create([
                'region_id' => $coast->id,
                'code' => $campus['code'],
                'name' => $campus['name'],
                'is_active' => true
            ]);
        }

        // ==================== NYANZA REGION (18 institutions) ====================
        $nyanzaCampuses = [
            // Universities
            ['code' => 'MASENO', 'name' => 'Maseno University'],
            ['code' => 'JOOUST', 'name' => 'Jaramogi Oginga Odinga University of Science and Technology'],
            ['code' => 'RU-N', 'name' => 'Rongo University'],
            ['code' => 'KSU-N', 'name' => 'Kisii University'],
            ['code' => 'MASENO-KIS', 'name' => 'Maseno University - Kisii Campus'],
            ['code' => 'JOOUST-HOMA', 'name' => 'JOOUST - Homa Bay Campus'],

            // Technical Institutes
            ['code' => 'KISP', 'name' => 'Kisumu Polytechnic'],
            ['code' => 'RTI-N', 'name' => 'Rongo Technical Institute'],
            ['code' => 'KISII-TECH', 'name' => 'Kisii Technical Institute'],
            ['code' => 'MIGORI-TECH', 'name' => 'Migori Technical Institute'],

            // Medical Training
            ['code' => 'KMTC-KSM', 'name' => 'Kenya Medical Training College - Kisumu'],
            ['code' => 'KMTC-KIS', 'name' => 'Kenya Medical Training College - Kisii'],
            ['code' => 'KMTC-MIG', 'name' => 'Kenya Medical Training College - Migori'],
            ['code' => 'KMTC-HOMA', 'name' => 'Kenya Medical Training College - Homa Bay'],
            ['code' => 'KMTC-NYAMIRA', 'name' => 'Kenya Medical Training College - Nyamira'],
            ['code' => 'KMTC-OGINGA', 'name' => 'Kenya Medical Training College - Oginga'],
            ['code' => 'KMTC-RACHUONYO', 'name' => 'Kenya Medical Training College - Rachuonyo'],
            ['code' => 'KMTC-SIAYA-N', 'name' => 'Kenya Medical Training College - Siaya'],
        ];

        foreach ($nyanzaCampuses as $campus) {
            Campus::create([
                'region_id' => $nyanza->id,
                'code' => $campus['code'],
                'name' => $campus['name'],
                'is_active' => true
            ]);
        }

        $this->command->info('Campuses seeded successfully! Total: ' . Campus::count());
    }
}
