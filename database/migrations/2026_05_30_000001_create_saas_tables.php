<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Subscription Plans
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price_monthly', 8, 2);
            $table->decimal('price_yearly', 8, 2);
            $table->json('features')->nullable();
            $table->integer('max_branches')->default(1);
            $table->integer('max_menus')->default(50);
            $table->integer('max_staff')->default(10);
            $table->timestamps();
        });

        // 2. Tenants (Restaurants)
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('slug')->unique();
            $table->string('logo')->nullable();
            $table->string('custom_domain')->nullable()->unique();
            $table->string('ssl_status')->default('pending'); // pending, active, failed
            $table->string('status')->default('active'); // active, suspended, trial
            $table->json('theme_settings')->nullable(); // primary_color, secondary_color, font_family, banner_url, etc.
            $table->foreignId('subscription_plan_id')->nullable()->constrained('subscription_plans')->onDelete('set null');
            $table->json('feature_flags')->nullable(); // delivery, pickup, qr_ordering, loyalty, coupons, whatsapp, marketing
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('subscription_ends_at')->nullable();
            $table->timestamps();
        });

        // 3. Branches
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('name');
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->json('operating_hours')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('status')->default('active'); // active, inactive
            $table->timestamps();
        });

        // 4. Restaurant Tables
        Schema::create('restaurant_tables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->string('table_number');
            $table->string('floor_name')->default('Ground Floor');
            $table->integer('capacity')->default(4);
            $table->string('status')->default('available'); // available, occupied, reserved
            $table->string('qr_code_identifier')->unique();
            $table->string('session_token')->nullable();
            $table->timestamps();
        });

        // 5. Menu Categories
        Schema::create('menu_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 6. Menu Subcategories
        Schema::create('menu_subcategories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('menu_categories')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 7. Products
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('menu_categories')->onDelete('cascade');
            $table->foreignId('subcategory_id')->nullable()->constrained('menu_subcategories')->onDelete('set null');
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 8, 2);
            $table->string('image')->nullable();
            $table->string('video_url')->nullable();
            $table->json('dietary_tags')->nullable(); // vegan, gluten-free, etc.
            $table->json('allergens')->nullable(); // nuts, dairy, etc.
            $table->integer('calories')->nullable();
            $table->json('availability_schedule')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 8. Product Variants
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('name'); // e.g. Small, Medium, Large
            $table->decimal('additional_price', 8, 2)->default(0.00);
            $table->timestamps();
        });

        // 9. Modifier Groups
        Schema::create('modifier_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->string('name'); // e.g. Extra Toppings, Choose Crust
            $table->integer('min_selection')->default(0);
            $table->integer('max_selection')->default(10);
            $table->timestamps();
        });

        // 10. Product Modifier Group Pivot
        Schema::create('product_modifier_group', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('modifier_group_id')->constrained('modifier_groups')->onDelete('cascade');
            $table->primary(['product_id', 'modifier_group_id']);
        });

        // 11. Modifiers
        Schema::create('modifiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('modifier_group_id')->constrained('modifier_groups')->onDelete('cascade');
            $table->string('name'); // e.g. Extra Cheese, Thin Crust
            $table->decimal('price', 8, 2)->default(0.00);
            $table->timestamps();
        });

        // 12. Suppliers
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('name');
            $table->string('contact_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        // 13. Inventory Items
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->string('name');
            $table->decimal('quantity', 10, 2)->default(0.00);
            $table->string('unit')->default('units'); // kg, L, units, etc.
            $table->decimal('low_stock_threshold', 10, 2)->default(5.00);
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->onDelete('set null');
            $table->timestamps();
        });

        // 14. Inventory Transactions
        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_item_id')->constrained('inventory_items')->onDelete('cascade');
            $table->enum('type', ['in', 'out', 'wastage']);
            $table->decimal('quantity', 10, 2);
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->nullable(); // Staff who logged it
            $table->timestamps();
        });

        // 15. Delivery Zones
        Schema::create('delivery_zones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->string('name');
            $table->decimal('delivery_fee', 8, 2)->default(0.00);
            $table->decimal('min_order_amount', 8, 2)->default(0.00);
            $table->text('coordinates')->nullable(); // JSON coordinates for zone drawing
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 16. Coupons
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('code')->unique();
            $table->enum('type', ['percentage', 'fixed']);
            $table->decimal('value', 8, 2);
            $table->decimal('min_order_amount', 8, 2)->default(0.00);
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 17. Orders
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->foreignId('table_id')->nullable()->constrained('restaurant_tables')->onDelete('set null');
            $table->foreignId('customer_id')->nullable(); // references users
            $table->foreignId('cashier_id')->nullable(); // references users
            $table->foreignId('waiter_id')->nullable(); // references users
            $table->foreignId('driver_id')->nullable(); // references users
            $table->string('order_type'); // dine_in, pickup, takeaway, delivery, scheduled
            $table->string('status')->default('received'); // received, preparing, cooking, ready, served, completed, out_for_delivery, delivered, cancelled, refunded
            $table->decimal('subtotal', 8, 2);
            $table->decimal('discount', 8, 2)->default(0.00);
            $table->decimal('tax', 8, 2)->default(0.00);
            $table->decimal('service_charge', 8, 2)->default(0.00);
            $table->decimal('delivery_fee', 8, 2)->default(0.00);
            $table->decimal('total_amount', 8, 2);
            $table->string('payment_status')->default('pending'); // pending, paid, partial, refunded
            $table->string('payment_method')->nullable(); // cash, stripe, paypal, razorpay, upi, paytm, phonepe, apple_pay, google_pay
            $table->decimal('commission_amount', 8, 2)->default(0.00); // 5% saas fee
            $table->text('special_instructions')->nullable();
            $table->string('otp_verification')->nullable();
            $table->timestamps();
        });

        // 18. Order Items
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->onDelete('set null');
            $table->integer('quantity')->default(1);
            $table->decimal('price', 8, 2);
            $table->decimal('total_price', 8, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 19. Order Item Modifiers
        Schema::create('order_item_modifiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_item_id')->constrained('order_items')->onDelete('cascade');
            $table->foreignId('modifier_id')->constrained('modifiers')->onDelete('cascade');
            $table->decimal('price', 8, 2);
            $table->timestamps();
        });

        // 20. Split Bills
        Schema::create('split_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->decimal('amount', 8, 2);
            $table->string('payment_method')->nullable();
            $table->string('status')->default('pending'); // pending, paid
            $table->timestamps();
        });

        // 21. Loyalty Memberships
        Schema::create('loyalty_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('user_id')->unique(); // references users
            $table->integer('points')->default(0);
            $table->string('tier')->default('silver'); // silver, gold, platinum, vip
            $table->timestamps();
        });

        // 22. Loyalty History
        Schema::create('loyalty_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loyalty_membership_id')->constrained('loyalty_memberships')->onDelete('cascade');
            $table->integer('points_change');
            $table->string('action'); // order, referral, review, birthday
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 23. Customer Engagement Rewards (Scratch Card, Spin Wheel)
        Schema::create('customer_engagement_rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('user_id')->nullable(); // references users
            $table->string('activity_type'); // spin_wheel, scratch_card
            $table->string('reward_type'); // coupon, discount, points, free_item
            $table->text('reward_details')->nullable();
            $table->boolean('is_redeemed')->default(false);
            $table->timestamps();
        });

        // 24. Marketing Campaigns
        Schema::create('marketing_campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('name');
            $table->string('channel'); // email, sms, whatsapp, push
            $table->string('subject')->nullable();
            $table->text('body_template')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->string('status')->default('draft'); // draft, scheduled, sent, failed
            $table->timestamps();
        });

        // 25. Audit Logs
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable(); // references users
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->onDelete('cascade');
            $table->string('action');
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });

        // 26. SaaS Invoices
        Schema::create('saas_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->decimal('amount', 8, 2);
            $table->string('status')->default('paid'); // paid, pending, failed
            $table->string('pdf_path')->nullable();
            $table->timestamp('billing_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saas_invoices');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('marketing_campaigns');
        Schema::dropIfExists('customer_engagement_rewards');
        Schema::dropIfExists('loyalty_history');
        Schema::dropIfExists('loyalty_memberships');
        Schema::dropIfExists('split_bills');
        Schema::dropIfExists('order_item_modifiers');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('delivery_zones');
        Schema::dropIfExists('inventory_transactions');
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('modifiers');
        Schema::dropIfExists('product_modifier_group');
        Schema::dropIfExists('modifier_groups');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('products');
        Schema::dropIfExists('menu_subcategories');
        Schema::dropIfExists('menu_categories');
        Schema::dropIfExists('restaurant_tables');
        Schema::dropIfExists('branches');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('subscription_plans');
    }
};
