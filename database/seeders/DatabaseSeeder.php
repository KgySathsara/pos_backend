<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Organization
        $org = \App\Models\Organization::first();
        if (!$org) {
            $org = \App\Models\Organization::create([
                'name' => 'Kgy Sathsara',
                'phone' => '0771234567',
                'currency' => 'Rs.',
                'default_tax_rate' => 0
            ]);
        }
        $orgId = $org->id;

        // 2. User
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::factory()->create([
                'organization_id' => $orgId,
                'name' => 'Kgy Sathsara',
                'email' => 'admin@example.com',
                'password' => Hash::make('password123'),
            ]);
        }

        // 3. Products
        $productsData = [
            ['name' => 'Wireless Headphones', 'price' => 12500, 'stock' => 50],
            ['name' => 'Gaming Mouse', 'price' => 4500, 'stock' => 120],
            ['name' => 'Mechanical Keyboard', 'price' => 8900, 'stock' => 75],
            ['name' => 'USB-C Hub', 'price' => 3200, 'stock' => 200],
            ['name' => '27-inch Monitor', 'price' => 65000, 'stock' => 25],
            ['name' => 'Webcam 1080p', 'price' => 5400, 'stock' => 80],
            ['name' => 'Bluetooth Speaker', 'price' => 6800, 'stock' => 60],
            ['name' => 'Laptop Stand', 'price' => 2100, 'stock' => 150],
            ['name' => 'External SSD 1TB', 'price' => 18500, 'stock' => 40],
            ['name' => 'Ergonomic Chair', 'price' => 45000, 'stock' => 15],
            ['name' => 'Smartphone Tripod', 'price' => 1500, 'stock' => 300],
            ['name' => 'Smart Watch', 'price' => 11000, 'stock' => 90],
        ];

        $productModels = [];
        foreach ($productsData as $index => $p) {
            $productModels[] = Product::updateOrCreate(
                ['name' => $p['name']],
                [
                    'organization_id' => $orgId,
                    'price' => $p['price'],
                    'stock_quantity' => $p['stock'],
                    'barcode' => '800' . rand(100000, 999999),
                    'description' => 'High quality ' . strtolower($p['name'])
                ]
            );
        }

        // 4. Customers
        $customersData = [
            ['name' => 'John Doe', 'phone' => '0710000001', 'email' => 'john@example.com'],
            ['name' => 'Jane Smith', 'phone' => '0710000002', 'email' => 'jane@example.com'],
            ['name' => 'Amal Perera', 'phone' => '0710000003', 'email' => 'amal@example.com'],
            ['name' => 'Kamal Silva', 'phone' => '0710000004', 'email' => 'kamal@example.com'],
            ['name' => 'Nimali Fernando', 'phone' => '0710000005', 'email' => 'nimali@example.com'],
        ];

        $customerModels = [];
        foreach ($customersData as $c) {
            $customerModels[] = \App\Models\Customer::updateOrCreate(
                ['email' => $c['email']],
                [
                    'organization_id' => $orgId,
                    'name' => $c['name'],
                    'phone' => $c['phone'],
                    'loyalty_points' => rand(50, 500)
                ]
            );
        }

        // 5. Orders & Order Items (Last 30 Days)
        for ($i = 0; $i < 60; $i++) {
            $date = now()->subDays(rand(0, 30))->subMinutes(rand(0, 1440));
            $customer = rand(0, 3) == 0 ? $customerModels[array_rand($customerModels)] : null; // 25% have customers
            
            $numItems = rand(1, 4);
            $subtotal = 0;
            $items = [];
            
            for ($j = 0; $j < $numItems; $j++) {
                $p = $productModels[array_rand($productModels)];
                $qty = rand(1, 3);
                $price = $p->price;
                $subtotal += ($price * $qty);
                $items[] = [
                    'product_id' => $p->id,
                    'quantity' => $qty,
                    'price' => $price,
                ];
            }

            $discount = rand(0, 1) == 1 ? ($subtotal * 0.05) : 0; // 5% discount randomly
            $tax = ($subtotal - $discount) * 0.08; // 8% tax
            $total = $subtotal - $discount + $tax;

            $order = \App\Models\Order::create([
                'organization_id' => $orgId,
                'subtotal_amount' => $subtotal,
                'tax_amount' => $tax,
                'discount_amount' => $discount,
                'total_amount' => $total,
                'payment_method' => ['cash', 'card'][rand(0, 1)],
                'status' => 'completed',
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            foreach ($items as $item) {
                \App\Models\OrderItem::create([
                    'organization_id' => $orgId,
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }
        }

        // 6. Accounting Transactions
        $accountingData = [
            ['type' => 'expense', 'category' => 'Rent', 'amount' => 50000, 'desc' => 'Monthly Shop Rent'],
            ['type' => 'expense', 'category' => 'Utilities', 'amount' => 12000, 'desc' => 'Electricity & Water'],
            ['type' => 'expense', 'category' => 'Salary', 'amount' => 85000, 'desc' => 'Staff Salaries'],
            ['type' => 'income', 'category' => 'Wholesale', 'amount' => 150000, 'desc' => 'B2B Sales to ABC Corp'],
            ['type' => 'expense', 'category' => 'Marketing', 'amount' => 5000, 'desc' => 'Facebook Ads'],
        ];

        foreach ($accountingData as $a) {
            \App\Models\AccountingTransaction::create([
                'organization_id' => $orgId,
                'type' => $a['type'],
                'category' => $a['category'],
                'amount' => $a['amount'],
                'description' => $a['desc'],
                'date' => now()->subDays(rand(1, 15))->format('Y-m-d')
            ]);
        }

        // 7. Employees
        $employeesData = [
            ['first_name' => 'Supun', 'last_name' => 'Madushan', 'email' => 'supun@example.com', 'role' => 'Cashier', 'salary' => 35000],
            ['first_name' => 'Lahiru', 'last_name' => 'Silva', 'email' => 'lahiru@example.com', 'role' => 'Store Manager', 'salary' => 65000],
            ['first_name' => 'Kavindu', 'last_name' => 'Perera', 'email' => 'kavindu@example.com', 'role' => 'Sales Assistant', 'salary' => 30000],
        ];

        foreach ($employeesData as $emp) {
            \App\Models\Employee::updateOrCreate(
                ['email' => $emp['email']],
                [
                    'organization_id' => $orgId,
                    'first_name' => $emp['first_name'],
                    'last_name' => $emp['last_name'],
                    'role' => $emp['role'],
                    'salary' => $emp['salary'],
                    'hire_date' => now()->subMonths(rand(1, 12))->format('Y-m-d')
                ]
            );
        }
    }
}
