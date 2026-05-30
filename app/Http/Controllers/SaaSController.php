<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Branch;
use App\Models\RestaurantTable;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ModifierGroup;
use App\Models\Modifier;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemModifier;
use App\Models\SplitBill;
use App\Models\InventoryItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SaaSController extends Controller
{
    // Fetch all current databases for reactive dashboard rendering
    public function getDashboardData()
    {
        try {
            $tenants = Tenant::with(['branches.tables', 'branches.inventoryItems'])->get();
            $products = Product::with(['variants', 'modifierGroups.modifiers', 'category'])->get();
            $categories = DB::table('menu_categories')->get();
            $orders = Order::with(['items.product', 'items.variant', 'items.modifiers.modifier', 'table', 'splitBills'])->orderBy('created_at', 'desc')->get();
            $staff = User::where('role', '!=', 'super_admin')->get();
            $plans = DB::table('subscription_plans')->get();
            $invoices = DB::table('saas_invoices')->orderBy('created_at', 'desc')->get();
            $auditLogs = DB::table('audit_logs')->orderBy('created_at', 'desc')->take(20)->get();

            return response()->json([
                'success' => true,
                'tenants' => $tenants,
                'products' => $products,
                'categories' => $categories,
                'orders' => $orders,
                'staff' => $staff,
                'plans' => $plans,
                'invoices' => $invoices,
                'auditLogs' => $auditLogs,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // Onboard a new restaurant tenant
    public function onboardTenant(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:tenants,slug',
            'custom_domain' => 'nullable|string|max:255|unique:tenants,custom_domain',
            'subscription_plan_id' => 'required|integer',
            'owner_name' => 'required|string|max:255',
            'owner_email' => 'required|email|max:255|unique:users,email',
            'owner_password' => 'required|string|min:6',
        ]);

        DB::beginTransaction();
        try {
            // Create tenant
            $tenant = Tenant::create([
                'company_name' => $validated['company_name'],
                'slug' => Str::slug($validated['slug']),
                'custom_domain' => $validated['custom_domain'],
                'ssl_status' => $validated['custom_domain'] ? 'active' : 'pending',
                'status' => 'active',
                'theme_settings' => [
                    'primary_color' => '#3498DB',
                    'secondary_color' => '#2ECC71',
                    'font_family' => 'Outfit',
                    'banner_url' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1000'
                ],
                'subscription_plan_id' => $validated['subscription_plan_id'],
                'feature_flags' => [
                    'delivery' => true,
                    'pickup' => true,
                    'qr_ordering' => true,
                    'loyalty' => true,
                    'coupons' => true,
                    'whatsapp' => true,
                    'marketing' => false
                ],
                'subscription_ends_at' => now()->addMonths(1),
            ]);

            // Create default branch
            $branch = Branch::create([
                'tenant_id' => $tenant->id,
                'name' => $validated['company_name'] . ' - Main Branch',
                'address' => '100 Restaurant Ave, Suite A',
                'phone' => '+15559000',
                'email' => 'main@' . $tenant->slug . '.com',
                'operating_hours' => ['open' => '08:00', 'close' => '22:00'],
                'status' => 'active'
            ]);

            // Create tables
            for ($i = 1; $i <= 5; $i++) {
                RestaurantTable::create([
                    'tenant_id' => $tenant->id,
                    'branch_id' => $branch->id,
                    'table_number' => 'T0' . $i,
                    'floor_name' => 'Main Dining',
                    'capacity' => 4,
                    'status' => 'available',
                    'qr_code_identifier' => 'QR-' . strtoupper($tenant->slug) . '-T0' . $i,
                ]);
            }

            // Create Owner User
            User::create([
                'name' => $validated['owner_name'],
                'email' => $validated['owner_email'],
                'password' => Hash::make($validated['owner_password']),
                'role' => 'owner',
                'tenant_id' => $tenant->id,
                'branch_id' => null,
                'status' => 'active'
            ]);

            // Seed a default menu category and products
            $category = DB::table('menu_categories')->insertGetId([
                'tenant_id' => $tenant->id,
                'branch_id' => $branch->id,
                'name' => 'Signature Platters',
                'description' => 'Chef special signature dishes',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $product = Product::create([
                'tenant_id' => $tenant->id,
                'branch_id' => $branch->id,
                'category_id' => $category,
                'name' => 'House Special Platter',
                'description' => 'A delicious assortment of house favorites cooked to perfection.',
                'price' => 19.99,
                'is_active' => true,
            ]);

            ProductVariant::create([
                'product_id' => $product->id,
                'name' => 'Standard Portions',
                'additional_price' => 0.00
            ]);

            // Create default supplier
            $supplierId = DB::table('suppliers')->insertGetId([
                'tenant_id' => $tenant->id,
                'name' => 'Central Pantry Supplies',
                'contact_name' => 'Sam Supplier',
                'phone' => '+15558000',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Create default inventory
            InventoryItem::create([
                'tenant_id' => $tenant->id,
                'branch_id' => $branch->id,
                'name' => 'Cooking Oil',
                'quantity' => 20.00,
                'unit' => 'L',
                'low_stock_threshold' => 5.00,
                'supplier_id' => $supplierId
            ]);

            // Add SaaS onboarding invoice
            $plan = DB::table('subscription_plans')->where('id', $tenant->subscription_plan_id)->first();
            DB::table('saas_invoices')->insert([
                'tenant_id' => $tenant->id,
                'amount' => $plan ? $plan->price_monthly : 49.00,
                'status' => 'paid',
                'pdf_path' => 'invoices/inv_' . Str::random(10) . '.pdf',
                'billing_date' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Log Audit
            DB::table('audit_logs')->insert([
                'user_id' => Auth::id() ?? 1,
                'tenant_id' => $tenant->id,
                'action' => 'Onboarded new tenant: ' . $tenant->company_name,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();
            return response()->json(['success' => true, 'tenant' => $tenant]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // Suspend / Activate Tenant
    public function updateTenantStatus(Request $request, $id)
    {
        $tenant = Tenant::findOrFail($id);
        $tenant->status = $tenant->status == 'active' ? 'suspended' : 'active';
        $tenant->save();

        DB::table('audit_logs')->insert([
            'user_id' => Auth::id() ?? 1,
            'tenant_id' => $tenant->id,
            'action' => 'Changed tenant status to ' . $tenant->status,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true, 'tenant' => $tenant]);
    }

    // Save White-label Branding
    public function updateTenantWhiteLabel(Request $request, $id)
    {
        $tenant = Tenant::findOrFail($id);
        $theme = $tenant->theme_settings;
        $theme['primary_color'] = $request->input('primary_color', $theme['primary_color']);
        $theme['secondary_color'] = $request->input('secondary_color', $theme['secondary_color']);
        $theme['font_family'] = $request->input('font_family', $theme['font_family']);
        $theme['logo'] = $request->input('logo', $tenant->logo);
        $tenant->theme_settings = $theme;
        
        if ($request->has('logo')) {
            $tenant->logo = $request->input('logo');
        }
        $tenant->save();

        return response()->json(['success' => true, 'tenant' => $tenant]);
    }

    // Save product menu item
    public function saveProduct(Request $request)
    {
        $productId = $request->input('id');
        $data = $request->only(['tenant_id', 'branch_id', 'category_id', 'name', 'description', 'price', 'calories']);
        $data['is_active'] = true;

        DB::beginTransaction();
        try {
            if ($productId) {
                $product = Product::findOrFail($productId);
                $product->update($data);
            } else {
                $product = Product::create($data);
                // Create a default variant
                ProductVariant::create([
                    'product_id' => $product->id,
                    'name' => 'Regular Sized',
                    'additional_price' => 0.00
                ]);
            }
            DB::commit();
            return response()->json(['success' => true, 'product' => $product]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // Delete product menu item
    public function deleteProduct($id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // Place new order
    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|integer',
            'branch_id' => 'required|integer',
            'table_id' => 'nullable|integer',
            'order_type' => 'required|string', // dine_in, pickup, delivery
            'special_instructions' => 'nullable|string',
            'items' => 'required|array',
            'subtotal' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'tax' => 'required|numeric',
            'delivery_fee' => 'nullable|numeric',
            'total_amount' => 'required|numeric',
            'payment_method' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $commission = round($validated['subtotal'] * 0.05, 2); // 5% platform commission

            $order = Order::create([
                'tenant_id' => $validated['tenant_id'],
                'branch_id' => $validated['branch_id'],
                'table_id' => $validated['table_id'],
                'order_type' => $validated['order_type'],
                'status' => 'received',
                'subtotal' => $validated['subtotal'],
                'discount' => $validated['discount'] ?? 0.00,
                'tax' => $validated['tax'],
                'service_charge' => $validated['order_type'] == 'dine_in' ? 3.00 : 0.00,
                'delivery_fee' => $validated['delivery_fee'] ?? 0.00,
                'total_amount' => $validated['total_amount'],
                'payment_status' => $validated['payment_method'] == 'cash' ? 'pending' : 'paid',
                'payment_method' => $validated['payment_method'],
                'commission_amount' => $commission,
                'special_instructions' => $validated['special_instructions'],
                'otp_verification' => $validated['order_type'] == 'delivery' ? rand(1000, 9999) : null
            ]);

            // Add items
            foreach ($validated['items'] as $item) {
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'] ?? null,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total_price' => $item['price'] * $item['quantity'],
                    'notes' => $item['notes'] ?? null
                ]);

                if (isset($item['modifiers'])) {
                    foreach ($item['modifiers'] as $modId => $modPrice) {
                        OrderItemModifier::create([
                            'order_item_id' => $orderItem->id,
                            'modifier_id' => $modId,
                            'price' => $modPrice
                        ]);
                    }
                }
            }

            // Update dining table status
            if ($validated['table_id']) {
                $table = RestaurantTable::find($validated['table_id']);
                if ($table) {
                    $table->status = 'occupied';
                    $table->session_token = Str::random(16);
                    $table->save();
                }
            }

            DB::commit();
            return response()->json(['success' => true, 'order_id' => $order->id]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // Update active order state
    public function updateOrderStatus(Request $request, $id)
    {
        $status = $request->input('status');
        
        DB::beginTransaction();
        try {
            $order = Order::findOrFail($id);
            $order->status = $status;

            if ($status == 'completed' || $status == 'delivered') {
                $order->payment_status = 'paid';
                
                // Settle dining table if completed
                if ($order->table_id) {
                    $table = RestaurantTable::find($order->table_id);
                    if ($table) {
                        $table->status = 'available';
                        $table->session_token = null;
                        $table->save();
                    }
                }

                // Deduct stock simulation
                $branchItems = InventoryItem::where('branch_id', $order->branch_id)->get();
                foreach ($branchItems as $invItem) {
                    // Deduct small mock portion for ingredients
                    $deduct = rand(10, 50) / 100;
                    $invItem->quantity = max(0, $invItem->quantity - $deduct);
                    $invItem->save();

                    // Log stock transaction
                    DB::table('inventory_transactions')->insert([
                        'inventory_item_id' => $invItem->id,
                        'type' => 'out',
                        'quantity' => $deduct,
                        'notes' => 'Auto-deducted for order #' . $order->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            $order->save();

            DB::commit();
            return response()->json(['success' => true, 'order' => $order]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // Settle cash bill
    public function settlePayment($id)
    {
        try {
            $order = Order::findOrFail($id);
            $order->payment_status = 'paid';
            $order->save();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // Split bills processing
    public function splitPayment(Request $request, $id)
    {
        $parts = $request->input('parts', 2);
        
        DB::beginTransaction();
        try {
            $order = Order::findOrFail($id);
            $splitAmount = round($order->total_amount / $parts, 2);

            // Delete old split bills if any
            SplitBill::where('order_id', $order->id)->delete();

            // Create new split bills
            for ($i = 0; $i < $parts; $i++) {
                SplitBill::create([
                    'order_id' => $order->id,
                    'amount' => $splitAmount,
                    'payment_method' => $request->input('payment_method', 'card'),
                    'status' => 'paid'
                ]);
            }

            $order->payment_status = 'split_paid';
            $order->status = 'completed';
            $order->save();

            // Settle table
            if ($order->table_id) {
                $table = RestaurantTable::find($order->table_id);
                if ($table) {
                    $table->status = 'available';
                    $table->session_token = null;
                    $table->save();
                }
            }

            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // Restock Inventory
    public function logInventoryTransaction(Request $request)
    {
        $validated = $request->validate([
            'inventory_item_id' => 'required|integer',
            'type' => 'required|string', // in, out, wastage
            'quantity' => 'required|numeric|min:0.1',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $item = InventoryItem::findOrFail($validated['inventory_item_id']);
            
            if ($validated['type'] == 'in') {
                $item->quantity += $validated['quantity'];
            } else {
                $item->quantity = max(0, $item->quantity - $validated['quantity']);
            }
            $item->save();

            DB::table('inventory_transactions')->insert([
                'inventory_item_id' => $item->id,
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'notes' => $validated['notes'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();
            return response()->json(['success' => true, 'item' => $item]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // Update staff roster
    public function updateStaffShift(Request $request, $id)
    {
        try {
            $staff = User::findOrFail($id);
            $staff->status = $request->input('status', $staff->status);
            $staff->save();
            return response()->json(['success' => true, 'staff' => $staff]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // User login authentication
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json(['success' => false, 'message' => 'Invalid email or password credentials.']);
        }

        if ($user->status !== 'active') {
            return response()->json(['success' => false, 'message' => 'Your account is suspended. Please contact the administrator.']);
        }

        $tenant = null;
        if ($user->tenant_id) {
            $tenant = Tenant::find($user->tenant_id);
        }

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'tenant_id' => $user->tenant_id,
                'branch_id' => $user->branch_id,
            ],
            'tenant' => $tenant
        ]);
    }

    // Owner creates new staff member
    public function saveStaff(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|string',
            'branch_id' => 'required|integer',
        ]);

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'tenant_id' => $validated['tenant_id'],
                'branch_id' => $validated['branch_id'],
                'status' => 'active'
            ]);

            return response()->json(['success' => true, 'staff' => $user]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }
}
