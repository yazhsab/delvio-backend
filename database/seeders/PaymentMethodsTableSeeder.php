<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PaymentMethodsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('payment_methods')->delete();
        
        \DB::table('payment_methods')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Cash',
                'slug' => 'cash',
                'instruction' => NULL,
                'secret_key' => NULL,
                'public_key' => NULL,
                'hash_key' => NULL,
                'is_active' => 1,
                'is_cash' => 1,
                'created_at' => '2021-01-09 12:38:10',
                'updated_at' => '2021-01-09 12:38:10',
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Stripe',
                'slug' => 'stripe',
                'instruction' => NULL,
                'secret_key' => 'YOUR_STRIPE_SECRET_KEY',
                'public_key' => 'YOUR_STRIPE_PUBLIC_KEY',
                'hash_key' => NULL,
                'is_active' => 1,
                'is_cash' => 0,
                'created_at' => '2021-01-09 12:38:10',
                'updated_at' => '2021-01-09 12:38:10',
                'deleted_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Paystack',
                'slug' => 'paystack',
                'instruction' => NULL,
                'secret_key' => 'YOUR_PAYSTACK_SECRET_KEY',
                'public_key' => 'YOUR_PAYSTACK_PUBLIC_KEY',
                'hash_key' => NULL,
                'is_active' => 1,
                'is_cash' => 0,
                'created_at' => '2021-01-09 12:38:10',
                'updated_at' => '2021-01-09 12:38:10',
                'deleted_at' => NULL,
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'RazorPay',
                'slug' => 'razorpay',
                'instruction' => NULL,
                'secret_key' => 'UzT2ScT5iKRnlQwq2odNPzXI',
                'public_key' => 'rzp_test_hNMNePIhEgHgP7',
                'hash_key' => 'whsec_KPrzeWUZJbDa4ux6OOZ6TSgwETwJ5lCX',
                'is_active' => 1,
                'is_cash' => 0,
                'created_at' => '2021-01-09 12:38:10',
                'updated_at' => '2021-01-09 12:38:10',
                'deleted_at' => NULL,
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'Flutterwave',
                'slug' => 'flutterwave',
                'instruction' => NULL,
                'secret_key' => 'FLWSECK_TEST-66e0a213eea4a4710f2e027a678a64ee-X',
                'public_key' => 'FLWPUBK_TEST-77a19b7c22b4940d5f600a31d65cbfc3-X',
                'hash_key' => 'FLWSECK_TEST95206dccf3cd',
                'is_active' => 1,
                'is_cash' => 0,
                'created_at' => '2021-01-09 12:38:10',
                'updated_at' => '2021-01-09 12:38:10',
                'deleted_at' => NULL,
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'Offline Payment',
                'slug' => 'offline',
                'instruction' => 'Send money my account as usually',
                'secret_key' => '',
                'public_key' => '',
                'hash_key' => '',
                'is_active' => 1,
                'is_cash' => 0,
                'created_at' => '2021-01-09 12:38:10',
                'updated_at' => '2021-01-09 12:38:10',
                'deleted_at' => NULL,
            ),
            6 => 
            array (
                'id' => 7,
                'name' => 'Billplz',
                'slug' => 'billplz',
                'instruction' => NULL,
                'secret_key' => '4e8389bd-f801-45ad-9da5-8f49b2eab1d2',
                'public_key' => '',
                'hash_key' => '',
                'is_active' => 1,
                'is_cash' => 0,
                'created_at' => '2021-01-09 12:38:10',
                'updated_at' => '2021-01-09 12:38:10',
                'deleted_at' => NULL,
            ),
            7 => 
            array (
                'id' => 8,
                'name' => 'Wallet',
                'slug' => 'wallet',
                'instruction' => NULL,
                'secret_key' => NULL,
                'public_key' => NULL,
                'hash_key' => NULL,
                'is_active' => 1,
                'is_cash' => 1,
                'created_at' => '2021-01-09 12:38:10',
                'updated_at' => '2021-01-09 12:38:10',
                'deleted_at' => NULL,
            ),
            8 => 
            array (
                'id' => 9,
                'name' => 'Abitmedia Cloud',
                'slug' => 'abitmedia',
                'instruction' => NULL,
                'secret_key' => '2y-13-tx-zsjtggeehkmygjbtsf-51z5-armmnw-ihbuspjufwubv4vxok6ery7wozao3wmggnxjgyg',
                'public_key' => NULL,
                'hash_key' => NULL,
                'is_active' => 1,
                'is_cash' => 0,
                'created_at' => '2021-01-09 12:38:10',
                'updated_at' => '2021-01-09 12:38:10',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}