<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TamilNaduSeeder extends Seeder
{
    public function run(): void
    {
        // India
        $indiaId = DB::table('countries')->insertGetId([
            'name' => 'India',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Tamil Nadu
        $tnId = DB::table('states')->insertGetId([
            'country_id' => $indiaId,
            'name' => 'Tamil Nadu',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // All 38 districts with major cities/areas
        $districts = [
            'Ariyalur' => ['Ariyalur', 'Jayankondam', 'Sendurai'],
            'Chengalpattu' => ['Chengalpattu', 'Mahabalipuram', 'Tambaram', 'Guduvanchery', 'Kelambakkam'],
            'Chennai' => [
                'Chennai', 'Adyar', 'Anna Nagar', 'T. Nagar', 'Velachery', 'Porur', 'Guindy',
                'Mylapore', 'Egmore', 'Nungambakkam', 'Chromepet', 'Pallavaram', 'Sholinganallur',
                'Perungudi', 'Thiruvanmiyur', 'Besant Nagar', 'Kodambakkam', 'Vadapalani',
                'Ashok Nagar', 'Royapettah', 'Kilpauk', 'Perambur', 'Kolathur', 'Ambattur',
                'Avadi', 'Madhavaram', 'Tondiarpet', 'Washermanpet',
            ],
            'Coimbatore' => [
                'Coimbatore', 'Pollachi', 'Mettupalayam', 'Valparai', 'Sulur',
                'Singanallur', 'Gandhipuram', 'RS Puram', 'Peelamedu', 'Saravanampatti', 'Ganapathy',
            ],
            'Cuddalore' => ['Cuddalore', 'Chidambaram', 'Virudhachalam', 'Neyveli'],
            'Dharmapuri' => ['Dharmapuri', 'Palacode', 'Pennagaram'],
            'Dindigul' => ['Dindigul', 'Palani', 'Kodaikanal', 'Oddanchatram', 'Natham'],
            'Erode' => ['Erode', 'Bhavani', 'Gobichettipalayam', 'Sathyamangalam', 'Perundurai'],
            'Kallakurichi' => ['Kallakurichi', 'Ulundurpet', 'Sankarapuram'],
            'Kancheepuram' => ['Kancheepuram', 'Sriperumbudur', 'Walajabad', 'Uthiramerur'],
            'Karur' => ['Karur', 'Kulithalai', 'Aravakurichi'],
            'Krishnagiri' => ['Krishnagiri', 'Hosur', 'Denkanikottai', 'Pochampalli'],
            'Madurai' => [
                'Madurai', 'Melur', 'Usilampatti', 'Thirumangalam', 'Peraiyur',
                'Teppakulam', 'Goripalayam', 'Tallakulam',
            ],
            'Mayiladuthurai' => ['Mayiladuthurai', 'Sirkazhi', 'Kuthalam'],
            'Nagapattinam' => ['Nagapattinam', 'Thirukkuvalai', 'Kilvelur'],
            'Kanyakumari' => ['Nagercoil', 'Kanyakumari', 'Marthandam', 'Colachel', 'Padmanabhapuram'],
            'Namakkal' => ['Namakkal', 'Tiruchengode', 'Rasipuram', 'Paramathi-Velur'],
            'Nilgiris' => ['Ooty', 'Coonoor', 'Kotagiri', 'Gudalur'],
            'Perambalur' => ['Perambalur', 'Kunnam', 'Veppanthattai'],
            'Pudukkottai' => ['Pudukkottai', 'Aranthangi', 'Illuppur'],
            'Ramanathapuram' => ['Ramanathapuram', 'Paramakudi', 'Rameswaram', 'Kadaladi'],
            'Ranipet' => ['Ranipet', 'Arcot', 'Walajah', 'Arakkonam'],
            'Salem' => ['Salem', 'Attur', 'Mettur', 'Omalur', 'Edappadi', 'Hasthampatti', 'Fairlands'],
            'Sivaganga' => ['Sivaganga', 'Karaikudi', 'Devakottai', 'Manamadurai'],
            'Tenkasi' => ['Tenkasi', 'Courtallam', 'Sankarankoil', 'Kadayanallur'],
            'Thanjavur' => ['Thanjavur', 'Kumbakonam', 'Pattukkottai', 'Orathanadu'],
            'Theni' => ['Theni', 'Periyakulam', 'Bodinayakanur', 'Uthamapalayam'],
            'Thoothukudi' => ['Thoothukudi', 'Tiruchendur', 'Kovilpatti', 'Kayathar', 'Ettayapuram'],
            'Tiruchirappalli' => [
                'Tiruchirappalli', 'Srirangam', 'Lalgudi', 'Musiri', 'Manapparai',
                'Thillai Nagar', 'Woraiyur', 'Cantonment',
            ],
            'Tirunelveli' => ['Tirunelveli', 'Palayamkottai', 'Ambasamudram', 'Cheranmahadevi', 'Nanguneri'],
            'Tirupathur' => ['Tirupathur', 'Vaniyambadi', 'Ambur', 'Natrampalli'],
            'Tiruppur' => ['Tiruppur', 'Avinashi', 'Udumalpet', 'Palladam', 'Kangeyam', 'Dharapuram'],
            'Tiruvallur' => ['Tiruvallur', 'Poonamallee', 'Gummidipoondi', 'Thiruvottiyur', 'Red Hills', 'Ennore'],
            'Tiruvannamalai' => ['Tiruvannamalai', 'Arani', 'Cheyyar', 'Polur', 'Chengam'],
            'Tiruvarur' => ['Tiruvarur', 'Mannargudi', 'Thiruthuraipoondi', 'Nannilam'],
            'Vellore' => ['Vellore', 'Katpadi', 'Gudiyatham', 'Pernambut'],
            'Viluppuram' => ['Viluppuram', 'Tindivanam', 'Gingee'],
            'Virudhunagar' => ['Virudhunagar', 'Sivakasi', 'Srivilliputhur', 'Rajapalayam', 'Aruppukkottai'],
        ];

        $cities = [];
        foreach ($districts as $district => $districtCities) {
            foreach ($districtCities as $city) {
                $cities[] = [
                    'state_id' => $tnId,
                    'name' => $city,
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Batch insert for performance
        foreach (array_chunk($cities, 50) as $chunk) {
            DB::table('cities')->insert($chunk);
        }

        $this->command->info('Tamil Nadu seeded: ' . count($cities) . ' cities across ' . count($districts) . ' districts');
    }
}
