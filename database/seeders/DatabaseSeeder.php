<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =============================================
        // 1. ROLES
        // =============================================
        DB::table('model_has_roles')->delete();
        DB::table('roles')->delete();
        $roles = ['admin', 'manager', 'client', 'driver', 'city-admin'];
        foreach ($roles as $role) {
            Role::create(['name' => $role, 'guard_name' => 'web']);
        }
        $this->command->info('Roles seeded');

        // =============================================
        // 2. TAMIL NADU LOCATIONS
        // =============================================
        $this->call(TamilNaduSeeder::class);

        // =============================================
        // 3. DAYS OF WEEK
        // =============================================
        DB::table('days')->delete();
        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        foreach ($days as $day) {
            DB::table('days')->insert(['name' => $day, 'created_at' => now(), 'updated_at' => now()]);
        }
        $this->command->info('Days seeded');

        // =============================================
        // 4. CATEGORIES (India-relevant for all 4 verticals)
        // =============================================
        DB::table('categories')->delete();
        $categories = [
            // Food categories
            ['name' => 'South Indian', 'is_active' => true],
            ['name' => 'North Indian', 'is_active' => true],
            ['name' => 'Biryani & Rice', 'is_active' => true],
            ['name' => 'Chinese & Indo-Chinese', 'is_active' => true],
            ['name' => 'Desserts & Sweets', 'is_active' => true],
            ['name' => 'Beverages & Juices', 'is_active' => true],
            // Grocery categories
            ['name' => 'Rice & Grains', 'is_active' => true],
            ['name' => 'Spices & Masala', 'is_active' => true],
            ['name' => 'Vegetables', 'is_active' => true],
            ['name' => 'Fruits', 'is_active' => true],
            ['name' => 'Dairy & Eggs', 'is_active' => true],
            ['name' => 'Cooking Oil', 'is_active' => true],
            ['name' => 'Snacks & Packaged', 'is_active' => true],
            // Pharmacy categories
            ['name' => 'Medicines', 'is_active' => true],
            ['name' => 'Ayurvedic & Herbal', 'is_active' => true],
            ['name' => 'Personal Care', 'is_active' => true],
            ['name' => 'Baby Care', 'is_active' => true],
            // Courier categories
            ['name' => 'Documents', 'is_active' => true],
            ['name' => 'Parcel', 'is_active' => true],
            ['name' => 'Fragile Items', 'is_active' => true],
        ];
        $categoryIds = [];
        foreach ($categories as $cat) {
            $categoryIds[] = DB::table('categories')->insertGetId(array_merge($cat, ['created_at' => now(), 'updated_at' => now()]));
        }
        $this->command->info(count($categories) . ' Categories seeded');

        // =============================================
        // 6. VENDORS (Tamil Nadu based)
        // =============================================
        // Delete dependent tables first to avoid FK violations
        DB::table('model_has_roles')->delete();
        DB::table('wallets')->delete();
        DB::table('users')->delete();
        DB::table('order_products')->whereRaw('1=1')->delete();
        DB::table('orders')->whereRaw('1=1')->delete();
        DB::table('menu_product')->delete();
        DB::table('menus')->delete();
        DB::table('options')->delete();
        DB::table('option_groups')->delete();
        DB::table('products')->delete();
        DB::table('package_type_pricings')->delete();
        DB::table('payment_method_vendor')->delete();
        DB::table('category_vendor')->delete();
        DB::table('city_vendor')->delete();
        DB::table('day_vendor')->delete();
        DB::table('coupons')->delete();
        DB::table('vendors')->delete();
        $vendors = [
            ['name' => 'Saravana Bhavan', 'description' => 'Authentic South Indian Vegetarian Restaurant', 'phone' => '04428523452', 'email' => 'saravana@demo.app', 'address' => '21, Kennet Lane, Egmore, Chennai 600008', 'latitude' => '13.0735', 'longitude' => '80.2607', 'delivery_fee' => 30, 'delivery_range' => 10, 'tax' => 5, 'commission' => 15, 'pickup' => true, 'delivery' => true, 'is_active' => true, 'is_package_vendor' => false, 'gstin' => '33AABCS1234R1Z5', 'fssai_license' => '12345678901234'],
            ['name' => 'Dindigul Thalappakatti', 'description' => 'World Famous Biryani Since 1957', 'phone' => '04422541234', 'email' => 'thalappakatti@demo.app', 'address' => '78, Nelson Manickam Road, Aminjikarai, Chennai 600029', 'latitude' => '13.0694', 'longitude' => '80.2262', 'delivery_fee' => 40, 'delivery_range' => 15, 'tax' => 5, 'commission' => 12, 'pickup' => true, 'delivery' => true, 'is_active' => true, 'is_package_vendor' => false, 'gstin' => '33AABCD5678R1Z3', 'fssai_license' => '12345678901235'],
            ['name' => 'Annapoorna Sweets', 'description' => 'Traditional Sweets, Snacks & Meals from Coimbatore', 'phone' => '04224951234', 'email' => 'annapoorna@demo.app', 'address' => '209, East Arokiasamy Road, RS Puram, Coimbatore 641002', 'latitude' => '11.0034', 'longitude' => '76.9559', 'delivery_fee' => 25, 'delivery_range' => 8, 'tax' => 5, 'commission' => 10, 'pickup' => true, 'delivery' => true, 'is_active' => true, 'is_package_vendor' => false, 'gstin' => '33AABCA9012R1Z1', 'fssai_license' => '12345678901236'],
            ['name' => 'Pazhamudir Nilayam', 'description' => 'Fresh Vegetables, Fruits & Daily Essentials', 'phone' => '04428901234', 'email' => 'pazhamudir@demo.app', 'address' => '34, Bazullah Road, T. Nagar, Chennai 600017', 'latitude' => '13.0418', 'longitude' => '80.2341', 'delivery_fee' => 20, 'delivery_range' => 5, 'tax' => 0, 'commission' => 8, 'pickup' => true, 'delivery' => true, 'is_active' => true, 'is_package_vendor' => false],
            ['name' => 'Nilgiris Supermarket', 'description' => 'Premium Grocery & Household Store', 'phone' => '04424321234', 'email' => 'nilgiris@demo.app', 'address' => '12, Cathedral Road, Gopalapuram, Chennai 600086', 'latitude' => '13.0560', 'longitude' => '80.2536', 'delivery_fee' => 35, 'delivery_range' => 12, 'tax' => 0, 'commission' => 10, 'pickup' => true, 'delivery' => true, 'is_active' => true, 'is_package_vendor' => false],
            ['name' => 'Apollo Pharmacy', 'description' => 'Trusted Pharmacy - Medicines, Wellness & Health Products', 'phone' => '04428671234', 'email' => 'apollo@demo.app', 'address' => '59, Greams Road, Thousand Lights, Chennai 600006', 'latitude' => '13.0574', 'longitude' => '80.2533', 'delivery_fee' => 15, 'delivery_range' => 8, 'tax' => 5, 'commission' => 12, 'pickup' => true, 'delivery' => true, 'is_active' => true, 'is_package_vendor' => false, 'gstin' => '33AABAP3456R1Z7'],
            ['name' => 'Chennai Express Courier', 'description' => 'Fast & Safe Package Delivery across Tamil Nadu', 'phone' => '04428901567', 'email' => 'courier@demo.app', 'address' => '45, Anna Salai, Mount Road, Chennai 600002', 'latitude' => '13.0604', 'longitude' => '80.2640', 'delivery_fee' => 0, 'delivery_range' => 0, 'tax' => 18, 'commission' => 20, 'pickup' => false, 'delivery' => false, 'is_active' => true, 'is_package_vendor' => true, 'gstin' => '33AABCE7890R1Z9'],
            ['name' => 'TN Swift Parcels', 'description' => 'Same Day Parcel Delivery - Documents & Goods', 'phone' => '04428902345', 'email' => 'swift@demo.app', 'address' => '88, Nungambakkam High Road, Chennai 600034', 'latitude' => '13.0629', 'longitude' => '80.2432', 'delivery_fee' => 0, 'delivery_range' => 0, 'tax' => 18, 'commission' => 18, 'pickup' => false, 'delivery' => false, 'is_active' => true, 'is_package_vendor' => true],
        ];
        $vendorIds = [];
        foreach ($vendors as $v) {
            $vendorIds[] = DB::table('vendors')->insertGetId(array_merge($v, ['created_at' => now(), 'updated_at' => now()]));
        }
        $this->command->info(count($vendors) . ' Vendors seeded');

        // Vendor-Category assignments using actual IDs (0-indexed arrays)
        // vendorIndex => [categoryIndexes]
        $vc = [0 => [0,4,5], 1 => [1,2], 2 => [0,4,5], 3 => [6,7,8,9,10,11], 4 => [6,7,8,9,10,11,12], 5 => [13,14,15,16], 6 => [17,18,19], 7 => [17,18]];
        foreach ($vc as $vi => $cis) {
            foreach ($cis as $ci) {
                DB::table('category_vendor')->insert(['vendor_id' => $vendorIds[$vi], 'category_id' => $categoryIds[$ci]]);
            }
        }

        // Vendor-City assignments (has timestamps)
        $chennaiCityIds = DB::table('cities')->whereIn('name', ['Chennai', 'Adyar', 'Anna Nagar', 'T. Nagar', 'Velachery', 'Porur', 'Guindy', 'Mylapore', 'Egmore'])->pluck('id')->toArray();
        foreach ($vendorIds as $vid) {
            foreach ($chennaiCityIds as $cid) {
                DB::table('city_vendor')->insert(['vendor_id' => $vid, 'city_id' => $cid, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
            }
        }

        // Vendor operating days (no timestamps in pivot)
        $dayIds = DB::table('days')->pluck('id');
        foreach ($vendorIds as $vid) {
            foreach ($dayIds as $did) {
                DB::table('day_vendor')->insert(['vendor_id' => $vid, 'day_id' => $did, 'open' => '08:00', 'close' => '22:00']);
            }
        }
        $this->command->info('Vendor mappings seeded');

        // =============================================
        // 6b. USERS (after vendors so FK references work)
        // =============================================
        DB::table('users')->delete();
        $users = [
            ['name' => 'Admin', 'email' => 'admin@demo.app', 'phone' => '9876543210', 'role' => 'admin', 'vendor_id' => null],
            ['name' => 'Vendor Manager - Food', 'email' => 'manager.food@demo.app', 'phone' => '9876543211', 'role' => 'manager', 'vendor_id' => $vendorIds[0]],
            ['name' => 'Vendor Manager - Grocery', 'email' => 'manager.grocery@demo.app', 'phone' => '9876543212', 'role' => 'manager', 'vendor_id' => $vendorIds[3]],
            ['name' => 'Vendor Manager - Pharmacy', 'email' => 'manager.pharmacy@demo.app', 'phone' => '9876543213', 'role' => 'manager', 'vendor_id' => $vendorIds[5]],
            ['name' => 'Driver Rajan', 'email' => 'driver@demo.app', 'phone' => '9876543214', 'role' => 'driver', 'vendor_id' => null],
            ['name' => 'Customer Priya', 'email' => 'customer@demo.app', 'phone' => '9876543215', 'role' => 'client', 'vendor_id' => null],
            ['name' => 'Vendor Manager - Courier', 'email' => 'manager.courier@demo.app', 'phone' => '9876543216', 'role' => 'manager', 'vendor_id' => $vendorIds[6]],
        ];

        foreach ($users as $u) {
            $userId = DB::table('users')->insertGetId([
                'name' => $u['name'],
                'email' => $u['email'],
                'phone' => $u['phone'],
                'password' => Hash::make('password'),
                'is_active' => true,
                'commission' => 0,
                'vendor_id' => $u['vendor_id'],
                'code' => Str::random(5),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $user = User::find($userId);
            $user->assignRole($u['role']);
        }
        $this->command->info('Users seeded (all passwords: "password")');

        // =============================================
        // 7. PRODUCTS (44 products across all verticals)
        // =============================================
        DB::table('products')->delete();
        $products = [
            // Saravana Bhavan (1)
            ['name' => 'Masala Dosa', 'description' => 'Crispy rice crepe with spiced potato filling, served with sambar & chutney', 'price' => 120, 'discount_price' => 0, 'capacity' => '1', 'unit' => 'plate', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[0]],
            ['name' => 'Idli Sambar (4 pcs)', 'description' => 'Soft steamed rice cakes with lentil sambar and coconut chutney', 'price' => 80, 'discount_price' => 0, 'capacity' => '4', 'unit' => 'pcs', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[0]],
            ['name' => 'Pongal', 'description' => 'Pepper & cumin flavoured rice-lentil porridge with ghee', 'price' => 90, 'discount_price' => 0, 'capacity' => '1', 'unit' => 'bowl', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[0]],
            ['name' => 'Vada (2 pcs)', 'description' => 'Crispy fried urad dal doughnuts', 'price' => 60, 'discount_price' => 0, 'capacity' => '2', 'unit' => 'pcs', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[0]],
            ['name' => 'South Indian Thali', 'description' => 'Complete meal: rice, sambar, rasam, poriyal, curd, papad, payasam', 'price' => 199, 'discount_price' => 179, 'capacity' => '1', 'unit' => 'thali', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[0]],
            ['name' => 'Filter Coffee', 'description' => 'Traditional South Indian filter kaapi with fresh milk', 'price' => 40, 'discount_price' => 0, 'capacity' => '150', 'unit' => 'ml', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[0]],
            ['name' => 'Kesari', 'description' => 'Semolina sweet with saffron, cashews & ghee', 'price' => 70, 'discount_price' => 0, 'capacity' => '1', 'unit' => 'bowl', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[0]],
            ['name' => 'Uthappam', 'description' => 'Thick rice pancake topped with onions, tomato & green chilli', 'price' => 100, 'discount_price' => 0, 'capacity' => '1', 'unit' => 'plate', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[0]],
            // Thalappakatti (2)
            ['name' => 'Thalappakatti Chicken Biryani', 'description' => 'Signature Dindigul-style seeraga samba rice biryani with tender chicken', 'price' => 280, 'discount_price' => 249, 'capacity' => '1', 'unit' => 'plate', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[1]],
            ['name' => 'Mutton Biryani', 'description' => 'Aromatic seeraga samba biryani with succulent mutton pieces', 'price' => 350, 'discount_price' => 0, 'capacity' => '1', 'unit' => 'plate', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[1]],
            ['name' => 'Chicken 65', 'description' => 'Spicy deep-fried chicken marinated in red chilli & ginger', 'price' => 220, 'discount_price' => 0, 'capacity' => '1', 'unit' => 'plate', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[1]],
            ['name' => 'Butter Naan', 'description' => 'Soft tandoor-baked bread brushed with butter', 'price' => 45, 'discount_price' => 0, 'capacity' => '1', 'unit' => 'pc', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[1]],
            ['name' => 'Paneer Butter Masala', 'description' => 'Cottage cheese in rich tomato-cream gravy', 'price' => 200, 'discount_price' => 0, 'capacity' => '1', 'unit' => 'plate', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[1]],
            ['name' => 'Egg Biryani', 'description' => 'Fragrant seeraga samba rice biryani with boiled eggs', 'price' => 180, 'discount_price' => 0, 'capacity' => '1', 'unit' => 'plate', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[1]],
            // Annapoorna (3)
            ['name' => 'Mysore Pak', 'description' => 'Ghee-rich gram flour sweet, traditional recipe', 'price' => 450, 'discount_price' => 399, 'capacity' => '500', 'unit' => 'g', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[2]],
            ['name' => 'Jangiri', 'description' => 'Urad dal pretzel soaked in sugar syrup', 'price' => 300, 'discount_price' => 0, 'capacity' => '500', 'unit' => 'g', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[2]],
            ['name' => 'Murukku Combo Pack', 'description' => 'Assorted rice & urad dal murukkus', 'price' => 250, 'discount_price' => 0, 'capacity' => '500', 'unit' => 'g', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[2]],
            ['name' => 'Mini Tiffin Combo', 'description' => '2 Idli + 1 Vada + 1 Dosa + Sambar + Chutney', 'price' => 150, 'discount_price' => 129, 'capacity' => '1', 'unit' => 'combo', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[2]],
            ['name' => 'Badam Milk', 'description' => 'Rich almond milk with saffron', 'price' => 60, 'discount_price' => 0, 'capacity' => '200', 'unit' => 'ml', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[2]],
            // Pazhamudir (4) - Grocery
            ['name' => 'Ponni Raw Rice', 'description' => 'Premium Tamil Nadu Ponni boiled rice', 'price' => 75, 'discount_price' => 69, 'capacity' => '1', 'unit' => 'kg', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[3]],
            ['name' => 'Seeraga Samba Rice', 'description' => 'Aromatic biryani rice from Dindigul region', 'price' => 120, 'discount_price' => 0, 'capacity' => '1', 'unit' => 'kg', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[3]],
            ['name' => 'Fresh Tomato', 'description' => 'Farm-fresh ripe tomatoes', 'price' => 40, 'discount_price' => 0, 'capacity' => '500', 'unit' => 'g', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[3]],
            ['name' => 'Green Chilli', 'description' => 'Fresh green chillies', 'price' => 20, 'discount_price' => 0, 'capacity' => '250', 'unit' => 'g', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[3]],
            ['name' => 'Coconut', 'description' => 'Fresh husked coconut', 'price' => 35, 'discount_price' => 0, 'capacity' => '1', 'unit' => 'pc', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[3]],
            ['name' => 'Aavin Milk', 'description' => 'Aavin standardized milk (Tamil Nadu cooperative)', 'price' => 28, 'discount_price' => 0, 'capacity' => '500', 'unit' => 'ml', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[3]],
            ['name' => 'Turmeric Powder', 'description' => 'Pure Erode turmeric powder', 'price' => 90, 'discount_price' => 0, 'capacity' => '200', 'unit' => 'g', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[3]],
            ['name' => 'Gingelly Oil (Nallennai)', 'description' => 'Cold-pressed sesame oil', 'price' => 250, 'discount_price' => 229, 'capacity' => '1', 'unit' => 'litre', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[3]],
            // Nilgiris (5) - Premium Grocery
            ['name' => 'Aashirvaad Atta', 'description' => 'Whole wheat flour for chapati', 'price' => 295, 'discount_price' => 275, 'capacity' => '5', 'unit' => 'kg', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[4]],
            ['name' => 'Toor Dal', 'description' => 'Premium arhar/toor dal for sambar', 'price' => 160, 'discount_price' => 0, 'capacity' => '1', 'unit' => 'kg', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[4]],
            ['name' => 'Amul Butter', 'description' => 'Pasteurized butter', 'price' => 56, 'discount_price' => 0, 'capacity' => '100', 'unit' => 'g', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[4]],
            ['name' => 'Maggi Noodles Pack', 'description' => 'Masala instant noodles - family pack', 'price' => 96, 'discount_price' => 84, 'capacity' => '8', 'unit' => 'pcs', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[4]],
            ['name' => 'Haldiram Mixture', 'description' => 'Crispy South Indian mixture snack', 'price' => 120, 'discount_price' => 0, 'capacity' => '400', 'unit' => 'g', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[4]],
            ['name' => 'Banana (Nendran)', 'description' => 'Kerala Nendran banana', 'price' => 60, 'discount_price' => 0, 'capacity' => '6', 'unit' => 'pcs', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[4]],
            // Apollo Pharmacy (6)
            ['name' => 'Dolo 650mg', 'description' => 'Paracetamol tablets for fever & pain', 'price' => 30, 'discount_price' => 0, 'capacity' => '15', 'unit' => 'tablets', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[5]],
            ['name' => 'Crocin Advance', 'description' => 'Paracetamol 500mg tablets', 'price' => 26, 'discount_price' => 0, 'capacity' => '20', 'unit' => 'tablets', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[5]],
            ['name' => 'Zandu Balm', 'description' => 'Ayurvedic pain relief balm', 'price' => 55, 'discount_price' => 0, 'capacity' => '25', 'unit' => 'ml', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[5]],
            ['name' => 'Himalaya Neem Face Wash', 'description' => 'Herbal face wash for clear skin', 'price' => 175, 'discount_price' => 155, 'capacity' => '150', 'unit' => 'ml', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[5]],
            ['name' => 'Dabur Chyawanprash', 'description' => 'Ayurvedic immunity booster', 'price' => 350, 'discount_price' => 315, 'capacity' => '500', 'unit' => 'g', 'package_count' => '1', 'featured' => true, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[5]],
            ['name' => 'Dettol Handwash', 'description' => 'Antibacterial liquid handwash', 'price' => 99, 'discount_price' => 0, 'capacity' => '200', 'unit' => 'ml', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[5]],
            ['name' => 'ORS Powder', 'description' => 'Oral rehydration salts - lemon flavour', 'price' => 22, 'discount_price' => 0, 'capacity' => '5', 'unit' => 'sachets', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[5]],
            ['name' => 'Johnson Baby Powder', 'description' => 'Gentle baby powder', 'price' => 180, 'discount_price' => 0, 'capacity' => '200', 'unit' => 'g', 'package_count' => '1', 'featured' => false, 'deliverable' => true, 'is_active' => true, 'vendor_id' => $vendorIds[5]],
        ];
        $productIds = [];
        foreach ($products as $p) {
            $productIds[] = DB::table('products')->insertGetId(array_merge($p, ['created_at' => now(), 'updated_at' => now()]));
        }
        $this->command->info(count($products) . ' Products seeded');

        // =============================================
        // 8. MENUS
        // =============================================
        DB::table('menus')->delete();
        DB::table('menu_product')->delete();
        $menus = [
            ['name' => 'Breakfast', 'vendor_id' => $vendorIds[0], 'is_active' => true],
            ['name' => 'South Indian Meals', 'vendor_id' => $vendorIds[0], 'is_active' => true],
            ['name' => 'Beverages', 'vendor_id' => $vendorIds[0], 'is_active' => true],
            ['name' => 'Biryani', 'vendor_id' => $vendorIds[1], 'is_active' => true],
            ['name' => 'Starters', 'vendor_id' => $vendorIds[1], 'is_active' => true],
            ['name' => 'Breads & Curries', 'vendor_id' => $vendorIds[1], 'is_active' => true],
            ['name' => 'Sweets', 'vendor_id' => $vendorIds[2], 'is_active' => true],
            ['name' => 'Snacks', 'vendor_id' => $vendorIds[2], 'is_active' => true],
            ['name' => 'Tiffin', 'vendor_id' => $vendorIds[2], 'is_active' => true],
        ];
        $menuIds = [];
        foreach ($menus as $m) {
            $menuIds[] = DB::table('menus')->insertGetId(array_merge($m, ['created_at' => now(), 'updated_at' => now()]));
        }
        // menuIndex => [productIndexes] (0-based)
        $mp = [0=>[0,1,2,3,7], 1=>[4], 2=>[5], 3=>[8,9,13], 4=>[10], 5=>[11,12], 6=>[14,15], 7=>[16], 8=>[17,18]];
        foreach ($mp as $mi => $pis) {
            foreach ($pis as $pi) {
                DB::table('menu_product')->insert(['menu_id' => $menuIds[$mi], 'product_id' => $productIds[$pi]]);
            }
        }
        $this->command->info('Menus seeded');

        // =============================================
        // 9. OPTION GROUPS & OPTIONS
        // =============================================
        DB::table('option_groups')->delete();
        DB::table('options')->delete();
        $ogs = [
            ['name' => 'Spice Level', 'vendor_id' => $vendorIds[0], 'multiple' => false, 'is_active' => true],
            ['name' => 'Add-ons', 'vendor_id' => $vendorIds[0], 'multiple' => true, 'is_active' => true],
            ['name' => 'Portion Size', 'vendor_id' => $vendorIds[1], 'multiple' => false, 'is_active' => true],
            ['name' => 'Weight', 'vendor_id' => $vendorIds[3], 'multiple' => false, 'is_active' => true],
        ];
        $ogIds = [];
        foreach ($ogs as $og) {
            $ogIds[] = DB::table('option_groups')->insertGetId(array_merge($og, ['created_at' => now(), 'updated_at' => now()]));
        }
        $opts = [
            ['name'=>'Mild','description'=>'Less spicy','price'=>0,'product_id'=>$productIds[0],'option_group_id'=>$ogIds[0],'vendor_id'=>$vendorIds[0],'is_active'=>true],
            ['name'=>'Medium','description'=>'Regular spice','price'=>0,'product_id'=>$productIds[0],'option_group_id'=>$ogIds[0],'vendor_id'=>$vendorIds[0],'is_active'=>true],
            ['name'=>'Extra Spicy','description'=>'Very spicy','price'=>0,'product_id'=>$productIds[0],'option_group_id'=>$ogIds[0],'vendor_id'=>$vendorIds[0],'is_active'=>true],
            ['name'=>'Extra Sambar','description'=>'Additional sambar','price'=>20,'product_id'=>$productIds[1],'option_group_id'=>$ogIds[1],'vendor_id'=>$vendorIds[0],'is_active'=>true],
            ['name'=>'Extra Chutney','description'=>'Additional chutney','price'=>15,'product_id'=>$productIds[1],'option_group_id'=>$ogIds[1],'vendor_id'=>$vendorIds[0],'is_active'=>true],
            ['name'=>'Ghee','description'=>'Extra ghee','price'=>25,'product_id'=>$productIds[1],'option_group_id'=>$ogIds[1],'vendor_id'=>$vendorIds[0],'is_active'=>true],
            ['name'=>'Regular','description'=>'Standard portion','price'=>0,'product_id'=>$productIds[8],'option_group_id'=>$ogIds[2],'vendor_id'=>$vendorIds[1],'is_active'=>true],
            ['name'=>'Family Pack','description'=>'Serves 3-4','price'=>450,'product_id'=>$productIds[8],'option_group_id'=>$ogIds[2],'vendor_id'=>$vendorIds[1],'is_active'=>true],
            ['name'=>'1 Kg','description'=>'','price'=>0,'product_id'=>$productIds[19],'option_group_id'=>$ogIds[3],'vendor_id'=>$vendorIds[3],'is_active'=>true],
            ['name'=>'5 Kg','description'=>'','price'=>300,'product_id'=>$productIds[19],'option_group_id'=>$ogIds[3],'vendor_id'=>$vendorIds[3],'is_active'=>true],
            ['name'=>'10 Kg','description'=>'','price'=>650,'product_id'=>$productIds[19],'option_group_id'=>$ogIds[3],'vendor_id'=>$vendorIds[3],'is_active'=>true],
        ];
        foreach ($opts as $o) {
            DB::table('options')->insert(array_merge($o, ['created_at' => now(), 'updated_at' => now()]));
        }
        $this->command->info('Options seeded');

        // =============================================
        // 10. PACKAGE TYPES & PRICING
        // =============================================
        DB::table('package_types')->delete();
        DB::table('package_type_pricings')->delete();
        $pts = [
            ['name'=>'Documents','description'=>'Letters, certificates - up to 1kg','is_active'=>true],
            ['name'=>'Small Parcel','description'=>'Small items - up to 5kg','is_active'=>true],
            ['name'=>'Medium Parcel','description'=>'Medium boxes - up to 15kg','is_active'=>true],
            ['name'=>'Fragile / Special','description'=>'Delicate items, special handling','is_active'=>true],
        ];
        $ptIds = [];
        foreach ($pts as $pt) {
            $ptIds[] = DB::table('package_types')->insertGetId(array_merge($pt, ['created_at' => now(), 'updated_at' => now()]));
        }
        $prs = [
            ['vendor_id'=>$vendorIds[6],'package_type_id'=>$ptIds[0],'max_booking_days'=>30,'size_price'=>50,'price_per_kg'=>false,'distance_price'=>5,'price_per_km'=>true,'is_active'=>true],
            ['vendor_id'=>$vendorIds[6],'package_type_id'=>$ptIds[1],'max_booking_days'=>30,'size_price'=>100,'price_per_kg'=>true,'distance_price'=>8,'price_per_km'=>true,'is_active'=>true],
            ['vendor_id'=>$vendorIds[6],'package_type_id'=>$ptIds[2],'max_booking_days'=>30,'size_price'=>200,'price_per_kg'=>true,'distance_price'=>12,'price_per_km'=>true,'is_active'=>true],
            ['vendor_id'=>$vendorIds[6],'package_type_id'=>$ptIds[3],'max_booking_days'=>14,'size_price'=>300,'price_per_kg'=>false,'distance_price'=>15,'price_per_km'=>true,'is_active'=>true],
            ['vendor_id'=>$vendorIds[7],'package_type_id'=>$ptIds[0],'max_booking_days'=>14,'size_price'=>40,'price_per_kg'=>false,'distance_price'=>4,'price_per_km'=>true,'is_active'=>true],
            ['vendor_id'=>$vendorIds[7],'package_type_id'=>$ptIds[1],'max_booking_days'=>14,'size_price'=>80,'price_per_kg'=>true,'distance_price'=>6,'price_per_km'=>true,'is_active'=>true],
        ];
        foreach ($prs as $pr) {
            DB::table('package_type_pricings')->insert(array_merge($pr, ['created_at' => now(), 'updated_at' => now()]));
        }
        $this->command->info('Package types & pricing seeded');

        // =============================================
        // 11. PAYMENT METHODS
        // =============================================
        DB::table('payment_methods')->delete();
        DB::table('payment_method_vendor')->delete();
        $pms = [
            ['name' => 'Cash on Delivery', 'slug' => 'cash', 'is_active' => true, 'is_cash' => true],
            ['name' => 'RazorPay (UPI/Card/NetBanking)', 'slug' => 'razorpay', 'is_active' => true, 'is_cash' => false],
            ['name' => 'Wallet', 'slug' => 'wallet', 'is_active' => true, 'is_cash' => false],
        ];
        foreach ($pms as $pm) {
            DB::table('payment_methods')->insert(array_merge($pm, ['created_at' => now(), 'updated_at' => now()]));
        }
        $pmIds = DB::table('payment_methods')->pluck('id');
        foreach ($vendorIds as $vid) {
            foreach ($pmIds as $pmId) {
                DB::table('payment_method_vendor')->insert(['payment_method_id' => $pmId, 'vendor_id' => $vid]);
            }
        }
        $this->command->info('Payment methods seeded');

        // =============================================
        // 12. CURRENCY & COUPONS & WALLETS
        // =============================================
        DB::table('currencies')->delete();
        DB::table('currencies')->insert(['name' => 'Indian Rupee', 'code' => 'INR', 'symbol' => '₹', 'country_code' => 'IN', 'created_at' => now(), 'updated_at' => now()]);

        DB::table('coupons')->delete();
        $coupons = [
            ['code'=>'WELCOME50','description'=>'Get Rs.50 off on first order','discount'=>50,'percentage'=>false,'times'=>1,'is_active'=>true,'expires_on'=>now()->addMonths(6)],
            ['code'=>'BIRYANI20','description'=>'20% off on Biryani orders','discount'=>20,'percentage'=>true,'times'=>100,'is_active'=>true,'expires_on'=>now()->addMonths(3)],
            ['code'=>'FREEDELIVERY','description'=>'Free delivery on orders above Rs.299','discount'=>40,'percentage'=>false,'times'=>500,'is_active'=>true,'expires_on'=>now()->addMonths(2)],
        ];
        foreach ($coupons as $c) {
            DB::table('coupons')->insert(array_merge($c, ['created_at' => now(), 'updated_at' => now()]));
        }

        DB::table('wallets')->delete();
        $userIds = DB::table('users')->pluck('id');
        foreach ($userIds as $uid) {
            DB::table('wallets')->insert(['user_id' => $uid, 'balance' => 0, 'created_at' => now(), 'updated_at' => now()]);
        }
        $this->command->info('Currency, Coupons, Wallets seeded');

        // =============================================
        // 13. SETTINGS
        // =============================================
        DB::table('settings')->delete();
        $settings = [
            ['key'=>'appName','value'=>'Delvio'], ['key'=>'websiteName','value'=>'Delvio'],
            ['key'=>'websiteColor','value'=>'#21a179'], ['key'=>'countryCode','value'=>'IN'],
            ['key'=>'currencyCode','value'=>'INR'], ['key'=>'currency','value'=>'₹'],
            ['key'=>'currencyCountryCode','value'=>'IN'], ['key'=>'timeZone','value'=>'Asia/Kolkata'],
            ['key'=>'appColorTheme.accentColor','value'=>'#64bda1'], ['key'=>'appColorTheme.primaryColor','value'=>'#21a179'],
            ['key'=>'appColorTheme.primaryColorDark','value'=>'#146149'],
            ['key'=>'appColorTheme.onboarding1Color','value'=>'#F9F9F9'], ['key'=>'appColorTheme.onboarding2Color','value'=>'#F6EFEE'],
            ['key'=>'appColorTheme.onboarding3Color','value'=>'#FFFBFC'],
            ['key'=>'appColorTheme.onboardingIndicatorDotColor','value'=>'#30C0D9'],
            ['key'=>'appColorTheme.onboardingIndicatorActiveDotColor','value'=>'#21a179'],
            ['key'=>'appColorTheme.openColor','value'=>'#00FF00'], ['key'=>'appColorTheme.closeColor','value'=>'#FF0000'],
            ['key'=>'appColorTheme.deliveryColor','value'=>'#FFBF00'], ['key'=>'appColorTheme.pickupColor','value'=>'#0000FF'],
            ['key'=>'appColorTheme.ratingColor','value'=>'#FFBF00'], ['key'=>'appColorTheme.pendingColor','value'=>'#0099FF'],
            ['key'=>'appColorTheme.preparingColor','value'=>'#0000FF'], ['key'=>'appColorTheme.enrouteColor','value'=>'#00FF00'],
            ['key'=>'appColorTheme.failedColor','value'=>'#FF0000'], ['key'=>'appColorTheme.cancelledColor','value'=>'#808080'],
            ['key'=>'appColorTheme.deliveredColor','value'=>'#01A368'], ['key'=>'appColorTheme.successfulColor','value'=>'#01A368'],
            ['key'=>'serviceKeyPath','value'=>'vault/firebase_service.json'],
            ['key'=>'websiteLogo','value'=>'/images/logo.png'], ['key'=>'favicon','value'=>'/images/logo.png'],
            ['key'=>'loginImage','value'=>'/images/login-office.jpeg'], ['key'=>'registerImage','value'=>'/images/login-office.jpeg'],
            ['key'=>'locale','value'=>'en'], ['key'=>'fallbackLocale','value'=>'ta'],
            ['key'=>'enableGST','value'=>'1'], ['key'=>'defaultVendorState','value'=>'33'],
            ['key'=>'enableOtpLogin','value'=>'1'], ['key'=>'otpGateway','value'=>'msg91'],
            ['key'=>'minOrderAmount','value'=>'99'], ['key'=>'maxOrderAmount','value'=>'50000'],
            ['key'=>'driverSearchRadius','value'=>'10'], ['key'=>'maxDriverOrderAtOnce','value'=>'3'],
            ['key'=>'distanceUnit','value'=>'km'],
        ];
        foreach ($settings as $s) {
            DB::table('settings')->insert($s);
        }
        $this->command->info('Settings seeded');

        // =============================================
        // 14. MEDIA / IMAGES (must run after all models are seeded)
        // =============================================
        $this->call(MediaTableSeeder::class);

        // =============================================
        // SUMMARY
        // =============================================
        $this->command->newLine();
        $this->command->info('========================================');
        $this->command->info('  Tamil Nadu POC - Seed Complete');
        $this->command->info('========================================');
        $this->command->info('  Categories: ' . DB::table('categories')->count());
        $this->command->info('  Vendors:    ' . DB::table('vendors')->count() . ' (3 Food, 2 Grocery, 1 Pharmacy, 2 Courier)');
        $this->command->info('  Products:   ' . DB::table('products')->count());
        $this->command->info('  Menus:      ' . DB::table('menus')->count());
        $this->command->info('  Options:    ' . DB::table('options')->count());
        $this->command->info('  Users:      ' . DB::table('users')->count());
        $this->command->info('  Cities:     ' . DB::table('cities')->count());
        $this->command->info('  Settings:   ' . DB::table('settings')->count());
        $this->command->newLine();
        $this->command->info('  Admin Login: admin@demo.app / password');
        $this->command->info('========================================');
    }
}
