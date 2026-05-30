<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Subscription Plans
        $planFree = DB::table('subscription_plans')->insertGetId([
            'name' => 'Free Trial',
            'description' => '14-day free trial for single-location restaurants',
            'price_monthly' => 0.00,
            'price_yearly' => 0.00,
            'features' => json_encode(['delivery' => true, 'pickup' => true, 'qr_ordering' => true, 'loyalty' => false, 'coupons' => false]),
            'max_branches' => 1,
            'max_menus' => 30,
            'max_staff' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $planPro = DB::table('subscription_plans')->insertGetId([
            'name' => 'Growth Pro',
            'description' => 'Perfect for growing multi-location restaurants',
            'price_monthly' => 49.00,
            'price_yearly' => 490.00,
            'features' => json_encode(['delivery' => true, 'pickup' => true, 'qr_ordering' => true, 'loyalty' => true, 'coupons' => true, 'whatsapp' => true]),
            'max_branches' => 3,
            'max_menus' => 150,
            'max_staff' => 15,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $planEnterprise = DB::table('subscription_plans')->insertGetId([
            'name' => 'Enterprise Elite',
            'description' => 'Unlimited scaling for national chains and franchises',
            'price_monthly' => 99.00,
            'price_yearly' => 990.00,
            'features' => json_encode(['delivery' => true, 'pickup' => true, 'qr_ordering' => true, 'loyalty' => true, 'coupons' => true, 'whatsapp' => true, 'marketing' => true]),
            'max_branches' => 10,
            'max_menus' => 500,
            'max_staff' => 50,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Seed Tenants (Restaurants)
        $tenantPizza = DB::table('tenants')->insertGetId([
            'company_name' => 'Pizza Palace',
            'slug' => 'pizza-palace',
            'logo' => '🍕',
            'custom_domain' => 'pizzapalace.com',
            'ssl_status' => 'active',
            'status' => 'active',
            'theme_settings' => json_encode([
                'primary_color' => '#E74C3C',
                'secondary_color' => '#F39C12',
                'font_family' => 'Outfit',
                'banner_url' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=1000'
            ]),
            'subscription_plan_id' => $planPro,
            'feature_flags' => json_encode([
                'delivery' => true,
                'pickup' => true,
                'qr_ordering' => true,
                'loyalty' => true,
                'coupons' => true,
                'whatsapp' => true,
                'marketing' => false
            ]),
            'trial_ends_at' => null,
            'subscription_ends_at' => now()->addMonths(6),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $tenantSushi = DB::table('tenants')->insertGetId([
            'company_name' => 'Sushi Bistro',
            'slug' => 'sushi-bistro',
            'logo' => '🍣',
            'custom_domain' => 'sushibistro.com',
            'ssl_status' => 'active',
            'status' => 'active',
            'theme_settings' => json_encode([
                'primary_color' => '#2ECC71',
                'secondary_color' => '#16A085',
                'font_family' => 'Outfit',
                'banner_url' => 'https://images.unsplash.com/photo-1579871494447-9811cf80d66c?q=80&w=1000'
            ]),
            'subscription_plan_id' => $planEnterprise,
            'feature_flags' => json_encode([
                'delivery' => true,
                'pickup' => true,
                'qr_ordering' => true,
                'loyalty' => true,
                'coupons' => true,
                'whatsapp' => true,
                'marketing' => true
            ]),
            'trial_ends_at' => null,
            'subscription_ends_at' => now()->addYears(1),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $tenantCafe = DB::table('tenants')->insertGetId([
            'company_name' => 'Cafe Noir',
            'slug' => 'cafe-noir',
            'logo' => '☕',
            'custom_domain' => null,
            'ssl_status' => 'pending',
            'status' => 'active',
            'theme_settings' => json_encode([
                'primary_color' => '#8E44AD',
                'secondary_color' => '#3498DB',
                'font_family' => 'Outfit',
                'banner_url' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?q=80&w=1000'
            ]),
            'subscription_plan_id' => $planFree,
            'feature_flags' => json_encode([
                'delivery' => false,
                'pickup' => true,
                'qr_ordering' => true,
                'loyalty' => false,
                'coupons' => true,
                'whatsapp' => false,
                'marketing' => false
            ]),
            'trial_ends_at' => now()->addDays(14),
            'subscription_ends_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Seed Branches
        // Pizza Palace: 2 branches
        $branchPizzaMain = DB::table('branches')->insertGetId([
            'tenant_id' => $tenantPizza,
            'name' => 'Pizza Palace - Downtown',
            'address' => '123 Main Street, City Centre',
            'phone' => '+15550100',
            'email' => 'downtown@pizzapalace.com',
            'operating_hours' => json_encode(['open' => '09:00', 'close' => '22:00']),
            'latitude' => 40.7128,
            'longitude' => -74.0060,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $branchPizzaSub = DB::table('branches')->insertGetId([
            'tenant_id' => $tenantPizza,
            'name' => 'Pizza Palace - Uptown Plaza',
            'address' => '456 Heights Blvd, Uptown',
            'phone' => '+15550101',
            'email' => 'uptown@pizzapalace.com',
            'operating_hours' => json_encode(['open' => '10:00', 'close' => '23:00']),
            'latitude' => 40.7306,
            'longitude' => -73.9352,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Sushi Bistro: 1 branch
        $branchSushiMain = DB::table('branches')->insertGetId([
            'tenant_id' => $tenantSushi,
            'name' => 'Sushi Bistro - Tokyo Square',
            'address' => '88 Sakura Avenue, West District',
            'phone' => '+15550200',
            'email' => 'tokyo@sushibistro.com',
            'operating_hours' => json_encode(['open' => '12:00', 'close' => '23:00']),
            'latitude' => 35.6762,
            'longitude' => 139.6503,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Cafe Noir: 1 branch
        $branchCafeMain = DB::table('branches')->insertGetId([
            'tenant_id' => $tenantCafe,
            'name' => 'Cafe Noir - Metro Station',
            'address' => '10 Railway Plaza, Central Metro',
            'phone' => '+15550300',
            'email' => 'metro@cafenoir.com',
            'operating_hours' => json_encode(['open' => '07:00', 'close' => '20:00']),
            'latitude' => 48.8566,
            'longitude' => 2.3522,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Seed Users and Roles
        // Super Admin
        DB::table('users')->insert([
            'name' => 'Super Admin',
            'email' => 'admin@restaurantos.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'tenant_id' => null,
            'branch_id' => null,
            'phone' => '+15559999',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Pizza Palace Owners & Staff
        DB::table('users')->insert([
            'name' => 'Sahil Khan (Owner)',
            'email' => 'owner@pizzapalace.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'tenant_id' => $tenantPizza,
            'branch_id' => null,
            'phone' => '+15551111',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            'name' => 'Downtown Manager',
            'email' => 'manager@pizzapalace.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'phone' => '+15552222',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            'name' => 'John Waiter',
            'email' => 'waiter@pizzapalace.com',
            'password' => Hash::make('password'),
            'role' => 'waiter',
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'phone' => '+15553333',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            'name' => 'Marco Chef',
            'email' => 'chef@pizzapalace.com',
            'password' => Hash::make('password'),
            'role' => 'chef',
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'phone' => '+15554444',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            'name' => 'Alice Cashier',
            'email' => 'cashier@pizzapalace.com',
            'password' => Hash::make('password'),
            'role' => 'cashier',
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'phone' => '+15555555',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Sushi Bistro Owner
        DB::table('users')->insert([
            'name' => 'Yuki Sato',
            'email' => 'owner@sushibistro.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'tenant_id' => $tenantSushi,
            'branch_id' => null,
            'phone' => '+15556666',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Cafe Noir Owner
        DB::table('users')->insert([
            'name' => 'Jean Noir',
            'email' => 'owner@cafenoir.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'tenant_id' => $tenantCafe,
            'branch_id' => null,
            'phone' => '+15557777',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Generic Customers
        $customerUser = DB::table('users')->insertGetId([
            'name' => 'David Customer',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'tenant_id' => null,
            'branch_id' => null,
            'phone' => '+15558888',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Seed Tables
        // Seed some tables for Pizza Palace Downtown
        for ($i = 1; $i <= 8; $i++) {
            DB::table('restaurant_tables')->insert([
                'tenant_id' => $tenantPizza,
                'branch_id' => $branchPizzaMain,
                'table_number' => 'T0' . $i,
                'floor_name' => $i > 6 ? 'VIP Section' : 'Ground Floor',
                'capacity' => $i % 2 == 0 ? 4 : 2,
                'status' => $i == 3 ? 'occupied' : ($i == 5 ? 'reserved' : 'available'),
                'qr_code_identifier' => 'QR-PIZZA-MAIN-T0' . $i,
                'session_token' => $i == 3 ? Str::random(16) : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Seed some tables for Sushi Bistro Tokyo Square
        for ($i = 1; $i <= 5; $i++) {
            DB::table('restaurant_tables')->insert([
                'tenant_id' => $tenantSushi,
                'branch_id' => $branchSushiMain,
                'table_number' => 'S0' . $i,
                'floor_name' => 'Ground Floor',
                'capacity' => 4,
                'status' => 'available',
                'qr_code_identifier' => 'QR-SUSHI-MAIN-S0' . $i,
                'session_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 6. Seed Menu Categories
        // Pizza Palace Categories
        $catPizza = DB::table('menu_categories')->insertGetId([
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'name' => 'Gourmet Pizzas',
            'description' => 'Freshly baked stone-oven woodfire pizzas with artisanal cheese',
            'image' => 'pizzas.jpg',
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $catSides = DB::table('menu_categories')->insertGetId([
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'name' => 'Garlic Sides & Wings',
            'description' => 'Crispy delicious sides to accompany your pizzas',
            'image' => 'sides.jpg',
            'sort_order' => 2,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $catDrinks = DB::table('menu_categories')->insertGetId([
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'name' => 'Soft Drinks & Mocktails',
            'description' => 'Refreshing beverages and sodas',
            'image' => 'drinks.jpg',
            'sort_order' => 3,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 7. Seed Products & Variants & Modifiers
        // Pizza Palace products
        $prodMargherita = DB::table('products')->insertGetId([
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'category_id' => $catPizza,
            'subcategory_id' => null,
            'name' => 'Margherita Classica',
            'description' => 'San Marzano tomato sauce, fresh mozzarella, organic sweet basil, extra virgin olive oil',
            'price' => 12.99,
            'image' => 'margherita.jpg',
            'dietary_tags' => json_encode(['Vegetarian']),
            'allergens' => json_encode(['Gluten', 'Dairy']),
            'calories' => 780,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Margherita sizes/variants
        DB::table('product_variants')->insert([
            ['product_id' => $prodMargherita, 'name' => 'Small 8"', 'additional_price' => 0.00, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $prodMargherita, 'name' => 'Medium 12"', 'additional_price' => 4.00, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $prodMargherita, 'name' => 'Large 16"', 'additional_price' => 8.00, 'created_at' => now(), 'updated_at' => now()]
        ]);

        $prodPepperoni = DB::table('products')->insertGetId([
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'category_id' => $catPizza,
            'subcategory_id' => null,
            'name' => 'Ultimate Pepperoni Double',
            'description' => 'Loaded with double spicy pepperoni, double mozzarella, tomato sauce, Italian herbs',
            'price' => 15.99,
            'image' => 'pepperoni.jpg',
            'dietary_tags' => json_encode([]),
            'allergens' => json_encode(['Gluten', 'Dairy']),
            'calories' => 1050,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Pepperoni sizes
        DB::table('product_variants')->insert([
            ['product_id' => $prodPepperoni, 'name' => 'Small 8"', 'additional_price' => 0.00, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $prodPepperoni, 'name' => 'Medium 12"', 'additional_price' => 5.00, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $prodPepperoni, 'name' => 'Large 16"', 'additional_price' => 9.00, 'created_at' => now(), 'updated_at' => now()]
        ]);

        // Pizza Modifiers (Extras)
        $modGroupPizza = DB::table('modifier_groups')->insertGetId([
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'name' => 'Extra Toppings',
            'min_selection' => 0,
            'max_selection' => 5,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Link Margherita and Pepperoni to modifier group
        DB::table('product_modifier_group')->insert([
            ['product_id' => $prodMargherita, 'modifier_group_id' => $modGroupPizza],
            ['product_id' => $prodPepperoni, 'modifier_group_id' => $modGroupPizza],
        ]);

        DB::table('modifiers')->insert([
            ['modifier_group_id' => $modGroupPizza, 'name' => 'Extra Mozzarella', 'price' => 2.00, 'created_at' => now(), 'updated_at' => now()],
            ['modifier_group_id' => $modGroupPizza, 'name' => 'Sliced Black Olives', 'price' => 1.50, 'created_at' => now(), 'updated_at' => now()],
            ['modifier_group_id' => $modGroupPizza, 'name' => 'Spicy Jalapeno', 'price' => 1.50, 'created_at' => now(), 'updated_at' => now()],
            ['modifier_group_id' => $modGroupPizza, 'name' => 'Truffle Oil Drizzle', 'price' => 3.00, 'created_at' => now(), 'updated_at' => now()]
        ]);

        // Side dishes
        DB::table('products')->insert([
            [
                'tenant_id' => $tenantPizza,
                'branch_id' => $branchPizzaMain,
                'category_id' => $catSides,
                'subcategory_id' => null,
                'name' => 'Garlic Dough Balls',
                'description' => 'Baked dough balls brushed with garlic butter, served with marinara dip',
                'price' => 6.99,
                'image' => 'garlic_balls.jpg',
                'dietary_tags' => json_encode(['Vegetarian']),
                'allergens' => json_encode(['Gluten', 'Dairy']),
                'calories' => 450,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tenant_id' => $tenantPizza,
                'branch_id' => $branchPizzaMain,
                'category_id' => $catSides,
                'subcategory_id' => null,
                'name' => 'Spicy Buffalo Wings',
                'description' => '8 piece crispy chicken wings tossed in fiery hot sauce, served with blue cheese dressing',
                'price' => 9.99,
                'image' => 'buffalo_wings.jpg',
                'dietary_tags' => json_encode([]),
                'allergens' => json_encode(['Dairy']),
                'calories' => 680,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // Drinks
        DB::table('products')->insert([
            [
                'tenant_id' => $tenantPizza,
                'branch_id' => $branchPizzaMain,
                'category_id' => $catDrinks,
                'subcategory_id' => null,
                'name' => 'Classic Coca Cola',
                'description' => 'Chilled 330ml can served with ice and fresh lemon slice',
                'price' => 2.50,
                'image' => 'coke.jpg',
                'dietary_tags' => json_encode(['Vegan', 'Gluten-Free']),
                'allergens' => json_encode([]),
                'calories' => 140,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tenant_id' => $tenantPizza,
                'branch_id' => $branchPizzaMain,
                'category_id' => $catDrinks,
                'subcategory_id' => null,
                'name' => 'Fresh Lemon Mint Cooler',
                'description' => 'Freshly squeezed lemons muddled with mint leaves, soda, crushed ice',
                'price' => 4.50,
                'image' => 'lemon_cooler.jpg',
                'dietary_tags' => json_encode(['Vegan', 'Gluten-Free', 'Vegetarian']),
                'allergens' => json_encode([]),
                'calories' => 85,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 8. Seed Suppliers
        $supplierVeg = DB::table('suppliers')->insertGetId([
            'tenant_id' => $tenantPizza,
            'name' => 'Green Valley Produce',
            'contact_name' => 'Bob Farmer',
            'phone' => '+15558800',
            'email' => 'sales@greenvalley.com',
            'address' => 'Green Fields Farm, County Road 4',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 9. Seed Inventory Items for Pizza Palace
        $invCheese = DB::table('inventory_items')->insertGetId([
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'name' => 'Mozzarella Cheese Blocks',
            'quantity' => 45.50,
            'unit' => 'kg',
            'low_stock_threshold' => 10.00,
            'supplier_id' => $supplierVeg,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $invPepperoni = DB::table('inventory_items')->insertGetId([
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'name' => 'Pepperoni Slices',
            'quantity' => 3.20, // Low stock! Should trigger alarm
            'unit' => 'kg',
            'low_stock_threshold' => 5.00,
            'supplier_id' => $supplierVeg,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $invDough = DB::table('inventory_items')->insertGetId([
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'name' => 'Prepared Pizza Dough',
            'quantity' => 120.00,
            'unit' => 'units',
            'low_stock_threshold' => 20.00,
            'supplier_id' => $supplierVeg,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Inventory Transactions
        DB::table('inventory_transactions')->insert([
            ['inventory_item_id' => $invCheese, 'type' => 'in', 'quantity' => 50.00, 'notes' => 'Weekly restocking delivery', 'user_id' => null, 'created_at' => now()->subDays(2), 'updated_at' => now()->subDays(2)],
            ['inventory_item_id' => $invCheese, 'type' => 'out', 'quantity' => 4.50, 'notes' => 'Kitchen daily usage', 'user_id' => null, 'created_at' => now()->subDay(), 'updated_at' => now()->subDay()],
            ['inventory_item_id' => $invPepperoni, 'type' => 'out', 'quantity' => 2.50, 'notes' => 'Dinner rush deduction', 'user_id' => null, 'created_at' => now()->subHours(5), 'updated_at' => now()->subHours(5)]
        ]);

        // 10. Seed Delivery Zones
        DB::table('delivery_zones')->insert([
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'name' => 'Downtown Core (Radius 2km)',
            'delivery_fee' => 2.50,
            'min_order_amount' => 15.00,
            'coordinates' => '[{"lat":40.7100,"lng":-74.0100},{"lat":40.7150,"lng":-74.0010}]',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 11. Seed Coupons
        DB::table('coupons')->insert([
            'tenant_id' => $tenantPizza,
            'code' => 'PIZZA20',
            'type' => 'percentage',
            'value' => 20.00,
            'min_order_amount' => 20.00,
            'start_date' => now()->subDays(5),
            'end_date' => now()->addDays(30),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 12. Seed Orders (Orders, OrderItems, Modifiers)
        $order1 = DB::table('orders')->insertGetId([
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'table_id' => 3, // Table T03
            'customer_id' => $customerUser,
            'order_type' => 'dine_in',
            'status' => 'cooking', // preparing timer active
            'subtotal' => 30.98,
            'discount' => 0.00,
            'tax' => 2.48,
            'service_charge' => 3.00,
            'delivery_fee' => 0.00,
            'total_amount' => 36.46,
            'payment_status' => 'pending',
            'payment_method' => null,
            'commission_amount' => 1.82,
            'special_instructions' => 'Make Margherita crust extra crispy please.',
            'created_at' => now()->subMinutes(12),
            'updated_at' => now()->subMinutes(12),
        ]);

        // Items for order1
        $item1 = DB::table('order_items')->insertGetId([
            'order_id' => $order1,
            'product_id' => $prodMargherita,
            'variant_id' => 2, // Medium size ($12.99 + $4.00 = $16.99)
            'quantity' => 1,
            'price' => 16.99,
            'total_price' => 16.99,
            'created_at' => now()->subMinutes(12),
            'updated_at' => now()->subMinutes(12),
        ]);

        // Add modifier to Margherita
        DB::table('order_item_modifiers')->insert([
            'order_item_id' => $item1,
            'modifier_id' => 1, // Extra Mozzarella ($2.00)
            'price' => 2.00,
            'created_at' => now()->subMinutes(12),
            'updated_at' => now()->subMinutes(12),
        ]);

        $item2 = DB::table('order_items')->insertGetId([
            'order_id' => $order1,
            'product_id' => $prodPepperoni,
            'variant_id' => 1, // Small size ($15.99)
            'quantity' => 1,
            'price' => 15.99,
            'total_price' => 15.99,
            'created_at' => now()->subMinutes(12),
            'updated_at' => now()->subMinutes(12),
        ]);

        // Past Completed Order (For dashboards sales analytics)
        $order2 = DB::table('orders')->insertGetId([
            'tenant_id' => $tenantPizza,
            'branch_id' => $branchPizzaMain,
            'table_id' => 4, // Table T04
            'customer_id' => $customerUser,
            'order_type' => 'pickup',
            'status' => 'completed',
            'subtotal' => 24.97,
            'discount' => 5.00, // Coupon applied
            'tax' => 1.60,
            'service_charge' => 0.00,
            'delivery_fee' => 0.00,
            'total_amount' => 21.57,
            'payment_status' => 'paid',
            'payment_method' => 'stripe',
            'commission_amount' => 1.08,
            'created_at' => now()->subHours(4),
            'updated_at' => now()->subHours(3),
        ]);

        DB::table('order_items')->insert([
            'order_id' => $order2,
            'product_id' => $prodMargherita,
            'variant_id' => 1, // Small ($12.99)
            'quantity' => 1,
            'price' => 12.99,
            'total_price' => 12.99,
            'created_at' => now()->subHours(4),
            'updated_at' => now()->subHours(4),
        ]);

        DB::table('order_items')->insert([
            'order_id' => $order2,
            'product_id' => $prodPepperoni,
            'variant_id' => 1, // Small ($15.99 - wait let's just make it garlic balls)
            'quantity' => 1,
            'price' => 9.99, // wings
            'total_price' => 9.99,
            'created_at' => now()->subHours(4),
            'updated_at' => now()->subHours(4),
        ]);

        // 13. Seed Loyalty Membership
        $loyMember = DB::table('loyalty_memberships')->insertGetId([
            'tenant_id' => $tenantPizza,
            'user_id' => $customerUser,
            'points' => 180,
            'tier' => 'gold',
            'created_at' => now()->subMonths(1),
            'updated_at' => now(),
        ]);

        DB::table('loyalty_history')->insert([
            ['loyalty_membership_id' => $loyMember, 'points_change' => 100, 'action' => 'order', 'notes' => 'Points earned on order #1', 'created_at' => now()->subDays(10)],
            ['loyalty_membership_id' => $loyMember, 'points_change' => 80, 'action' => 'referral', 'notes' => 'Referral signup reward', 'created_at' => now()->subDays(5)]
        ]);

        // 14. Seed Customer Engagement Scratch Cards
        DB::table('customer_engagement_rewards')->insert([
            'tenant_id' => $tenantPizza,
            'user_id' => $customerUser,
            'activity_type' => 'spin_wheel',
            'reward_type' => 'coupon',
            'reward_details' => 'FREEGARLIC - Free Garlic Dough Balls',
            'is_redeemed' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 15. Seed Marketing Campaign
        DB::table('marketing_campaigns')->insert([
            'tenant_id' => $tenantPizza,
            'name' => 'Weekend Pizza Special Blast',
            'channel' => 'email',
            'subject' => 'Craving Pizza? Get 20% off this weekend!',
            'body_template' => 'Hey {{name}}, we have a special deal for you! Use code PIZZA20 at checkout.',
            'scheduled_at' => now()->addDays(1),
            'status' => 'scheduled',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 16. Audit Logs
        DB::table('audit_logs')->insert([
            'user_id' => 2, // owner
            'tenant_id' => $tenantPizza,
            'action' => 'Updated menu pricing for Pepperoni Pizza',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 Mac Chrome',
            'payload' => json_encode(['product_id' => $prodPepperoni, 'new_price' => 15.99]),
            'created_at' => now()->subHours(2),
            'updated_at' => now()->subHours(2),
        ]);

        // 17. Seed SaaS Invoice
        DB::table('saas_invoices')->insert([
            'tenant_id' => $tenantPizza,
            'amount' => 49.00,
            'status' => 'paid',
            'pdf_path' => 'invoices/invoice_123.pdf',
            'billing_date' => now()->subMonth(),
            'created_at' => now()->subMonth(),
            'updated_at' => now()->subMonth(),
        ]);
    }
}
