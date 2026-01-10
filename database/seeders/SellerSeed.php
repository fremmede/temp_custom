<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SellerSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement("
        INSERT INTO `sellers` 
        (`id`, `user_id`, `shop_name`, `slug`, `verified_at`, `license_no`, `tax_paper`, `logo`, `banner`, `phone_no`, `address`, `facebook`, `google`, `twitter`, `youtube`, `meta_title`, `meta_description`, `created_at`, `updated_at`) 
        VALUES
        (1, 3, 'Demo Shop', 'demo-shop', '2025-09-11 20:48:15', NULL, '[]', '[]', '[]', '[{\"new_arrival\":\"1\"},{\"best_selling_products\":\"3\"},{\"best_rated_products\":\"2\"}]', '742 Evergreen Terrace, Springfield, USA', NULL, NULL, NULL, NULL, 'Demo Shop - Online Store', 'Neutral demo shop for testing purposes.', '2025-09-12 12:45:24', '2025-09-12 12:45:24');
        ");
    }
}
