<?php

namespace Database\Seeders;

use App\Models\Gateway;
use Illuminate\Database\Seeder;

class GatewaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gateways = [
            [
                'name' => 'Stripe', 'currency_id' => '4', 'mode' => 'Sandbox', 'status' => '1', 'charge' => '2', 'image' => NULL, 
                'data' => json_encode(['stripe_key' => env('STRIPE_KEY'), 'stripe_secret' => env('STRIPE_SECRET')]), 
                'manual_data' => NULL, 'is_manual' => '0', 'accept_img' => '0', 'namespace' => 'App\\Library\\StripeGateway', 'phone_required' => '0', 'instructions' => NULL, 'created_at' => '2024-02-18 17:45:52', 'updated_at' => '2024-02-18 17:54:44'
            ],
            [
                'name' => 'Mollie', 'currency_id' => '4', 'mode' => 'Sandbox', 'status' => '1', 'charge' => '2', 'image' => NULL, 
                'data' => json_encode(['api_key' => env('MOLLIE_KEY')]), 
                'manual_data' => NULL, 'is_manual' => '0', 'accept_img' => '0', 'namespace' => 'App\\Library\\Mollie', 'phone_required' => '0', 'instructions' => NULL, 'created_at' => '2024-02-18 17:45:52', 'updated_at' => '2024-02-18 17:54:44'
            ],
            [
                'name' => 'Paystack', 'currency_id' => '98', 'mode' => 'Sandbox', 'status' => '1', 'charge' => '2', 'image' => NULL, 
                'data' => json_encode(['public_key' => env('PAYSTACK_PUBLIC_KEY'), 'secret_key' => env('PAYSTACK_SECRET_KEY')]), 
                'manual_data' => NULL, 'is_manual' => '0', 'accept_img' => '0', 'namespace' => 'App\\Library\\Paystack', 'phone_required' => '0', 'instructions' => NULL, 'created_at' => '2024-02-18 17:45:52', 'updated_at' => '2024-02-18 17:54:44'
            ],
            [
                'name' => 'Razorpay', 'currency_id' => '60', 'mode' => 'Sandbox', 'status' => '1', 'charge' => '2', 'image' => NULL, 
                'data' => json_encode(['key_id' => env('RAZORPAY_KEY_ID'), 'key_secret' => env('RAZORPAY_KEY_SECRET')]), 
                'manual_data' => NULL, 'is_manual' => '0', 'accept_img' => '0', 'namespace' => 'App\\Library\\Razorpay', 'phone_required' => '0', 'instructions' => NULL, 'created_at' => '2024-02-18 17:45:52', 'updated_at' => '2024-02-18 17:54:44'
            ],
            [
                'name' => 'Instamojo', 'currency_id' => '60', 'mode' => 'Sandbox', 'status' => '1', 'charge' => '2', 'image' => NULL, 
                'data' => json_encode(['x_api_key' => env('INSTAMOJO_X_API_KEY'), 'x_auth_token' => env('INSTAMOJO_X_AUTH_TOKEN')]), 
                'manual_data' => NULL, 'is_manual' => '0', 'accept_img' => '0', 'namespace' => 'App\\Library\\Instamojo', 'phone_required' => '1', 'instructions' => NULL, 'created_at' => '2024-02-18 17:45:52', 'updated_at' => '2024-02-18 17:54:44'
            ],
            [
                'name' => 'Toyyibpay', 'currency_id' => '82', 'mode' => 'Sandbox', 'status' => '1', 'charge' => '2', 'image' => NULL, 
                'data' => json_encode(['user_secret_key' => env('TOYYIBPAY_USER_SECRET'), 'cateogry_code' => env('TOYYIBPAY_CATEGORY_CODE')]), 
                'manual_data' => NULL, 'is_manual' => '0', 'accept_img' => '0', 'namespace' => 'App\\Library\\Toyyibpay', 'phone_required' => '1', 'instructions' => NULL, 'created_at' => '2024-02-18 17:45:52', 'updated_at' => '2024-02-18 17:54:44'
            ],
            [
                'name' => 'Flutterwave', 'currency_id' => '98', 'mode' => 'Sandbox', 'status' => '1', 'charge' => '2', 'image' => NULL, 
                'data' => json_encode(['public_key' => env('FLW_PUB_KEY'), 'secret_key' => env('FLW_SEC_KEY'), 'encryption_key' => env('FLW_ENCRYPTION_KEY'), 'payment_options' => 'card']), 
                'manual_data' => NULL, 'is_manual' => '0', 'accept_img' => '0', 'namespace' => 'App\\Library\\Flutterwave', 'phone_required' => '0', 'instructions' => NULL, 'created_at' => '2024-02-18 17:45:52', 'updated_at' => '2024-02-18 17:54:44'
            ],
            [
                'name' => 'Thawani', 'currency_id' => '101', 'mode' => 'Sandbox', 'status' => '1', 'charge' => '2', 'image' => NULL, 
                'data' => json_encode(['secret_key' => env('THAWANI_SECRET_KEY'), 'publishable_key' => env('THAWANI_PUB_KEY')]), 
                'manual_data' => NULL, 'is_manual' => '0', 'accept_img' => '0', 'namespace' => 'App\\Library\\Thawani', 'phone_required' => '1', 'instructions' => NULL, 'created_at' => '2024-02-18 17:45:52', 'updated_at' => '2024-02-18 17:54:44'
            ],
            [
                'name' => 'Tap Payment', 'currency_id' => 116, 'mode' => 'Sandbox', 'status' => '1', 'charge' => 2, 'image' => NULL, 
                'data' => json_encode(['secret_key' => env('TAP_SECRET_KEY'), 'currency' => 'SAR']), 
                'manual_data' => NULL, 'is_manual' => '0', 'accept_img' => '0', 'namespace' => 'App\\Library\\TapPayment', 'phone_required' => 0, 'instructions' => NULL, 'created_at' => '2024-02-18 17:45:52', 'updated_at' => '2024-02-18 17:54:44'
            ],
            [
                'name' => 'Billplz', 'currency_id' => '82', 'mode' => 'Sandbox', 'status' => '1', 'charge' => 2, 'image' => NULL, 
                'data' => json_encode(['api_key' => env('BILLPLZ_API_KEY'), 'collection_id' => env('BILLPLZ_COLLECTION_ID')]), 
                'manual_data' => NULL, 'is_manual' => '0', 'accept_img' => '0', 'namespace' => 'App\\Library\\Billplz', 'phone_required' => '0', 'instructions' => NULL, 'created_at' => '2024-02-18 17:45:52', 'updated_at' => '2024-02-18 17:54:44'
            ],
            [
                'name' => 'Offline', 'currency_id' => '4', 'mode' => 'Sandbox', 'status' => '1', 'charge' => '0', 'image' => NULL, 'data' => '', 'manual_data' => '{"bank_info":{"bank_name":"May Bank","acc_holder":"FIRDAUS GROUP SDN BHD","acc_number":"562548543851"},"label":["Payment Note"],"is_required":["0"]}', 'is_manual' => '1', 'accept_img' => '1', 'namespace' => NULL, 'phone_required' => '0', 'instructions' => 'The payment require manual approve by the admin within 24~48 hours.', 'created_at' => '2024-02-18 17:45:52', 'updated_at' => '2025-01-04 07:29:37'
            ]
        ];

        Gateway::insert($gateways);
    }
}