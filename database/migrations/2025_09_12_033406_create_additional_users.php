<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $now = now();
        
        // Usuarios adicionales
        $users = [
            [
                'id' => 3,
                'email' => 'seller@admin.com',
                'phone' => '01737000003',
                'password' => '$2y$10$.bpk0ZQEMSxVMo7ppGzZSuU8J070ljqDrDurIDzXYyCK/P.98Z.5i',
                'permissions' => '[]',
                'first_name' => 'Seller',
                'last_name' => 'User',
                'user_type' => 'seller',
                'gender' => 'male',
                'date_of_birth' => NULL,
                'status' => 1,
                'is_user_banned' => 0,
                'newsletter_enable' => 0,
                'otp' => NULL,
                'firebase_auth_id' => NULL,
                'is_password_set' => 1,
                'images' => '[]',
                'socials' => '[]',
                'last_login' => NULL,
                'last_ip' => NULL,
                'last_password_change' => NULL,
                'image_id' => NULL,
                'role_id' => NULL,
                'pickup_hub_id' => NULL,
                'balance' => 0.000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'email' => 'delivery@admin.com',
                'phone' => '01737000004',
                'password' => '$2y$10$.bpk0ZQEMSxVMo7ppGzZSuU8J070ljqDrDurIDzXYyCK/P.98Z.5i',
                'permissions' => '[]',
                'first_name' => 'Delivery',
                'last_name' => 'Hero',
                'user_type' => 'delivery_hero',
                'gender' => 'male',
                'date_of_birth' => NULL,
                'status' => 1,
                'is_user_banned' => 0,
                'newsletter_enable' => 0,
                'otp' => NULL,
                'firebase_auth_id' => NULL,
                'is_password_set' => 1,
                'images' => '[]',
                'socials' => '[]',
                'last_login' => NULL,
                'last_ip' => NULL,
                'last_password_change' => NULL,
                'image_id' => NULL,
                'role_id' => NULL,
                'pickup_hub_id' => NULL,
                'balance' => 0.000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 5,
                'email' => 'customer@admin.com',
                'phone' => '01737000005',
                'password' => '$2y$10$.bpk0ZQEMSxVMo7ppGzZSuU8J070ljqDrDurIDzXYyCK/P.98Z.5i',
                'permissions' => '[]',
                'first_name' => 'Customer',
                'last_name' => 'User',
                'user_type' => 'customer',
                'gender' => 'male',
                'date_of_birth' => NULL,
                'status' => 1,
                'is_user_banned' => 0,
                'newsletter_enable' => 0,
                'otp' => NULL,
                'firebase_auth_id' => NULL,
                'is_password_set' => 1,
                'images' => '[]',
                'socials' => '[]',
                'last_login' => NULL,
                'last_ip' => NULL,
                'last_password_change' => NULL,
                'image_id' => NULL,
                'role_id' => NULL,
                'pickup_hub_id' => NULL,
                'balance' => 0.000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 6,
                'email' => 'staff@admin.com',
                'phone' => '01737000006',
                'password' => '$2y$10$.bpk0ZQEMSxVMo7ppGzZSuU8J070ljqDrDurIDzXYyCK/P.98Z.5i',
                'permissions' => '[]',
                'first_name' => 'Staff',
                'last_name' => 'User',
                'user_type' => 'staff',
                'gender' => 'male',
                'date_of_birth' => NULL,
                'status' => 1,
                'is_user_banned' => 0,
                'newsletter_enable' => 0,
                'otp' => NULL,
                'firebase_auth_id' => NULL,
                'is_password_set' => 1,
                'images' => '[]',
                'socials' => '[]',
                'last_login' => NULL,
                'last_ip' => NULL,
                'last_password_change' => NULL,
                'image_id' => NULL,
                'role_id' => NULL,
                'pickup_hub_id' => NULL,
                'balance' => 0.000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        \App\Models\User::insert($users);

        // Activaciones para los nuevos usuarios
        $activations = [
            [
                'user_id' => 3,
                'code' => 'seller123ActivationCode789XYZ',
                'completed' => 1,
                'completed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => 4,
                'code' => 'delivery456ActivationCodeABC123',
                'completed' => 1,
                'completed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => 5,
                'code' => 'customer789ActivationCodeDEF456',
                'completed' => 1,
                'completed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => 6,
                'code' => 'staff012ActivationCodeGHI789',
                'completed' => 1,
                'completed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        \App\Models\Activation::insert($activations);

        // Asignar rol de staff al usuario staff (ID 6, rol_id 2)
        DB::table('role_users')->insert([
            'user_id' => 6,
            'role_id' => 2,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reversible - datos semilla del sistema
    }
};