<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Category;
use App\Models\Customer;
use App\Models\ExchangeRate;
use App\Models\Movement;
use App\Models\Payable;
use App\Models\Receivable;
use App\Models\Supplier;
use App\Models\User;
use App\Services\ExchangeRateService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Demo User
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Alex Rivera',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // 2. Daily Exchange Rate (165.50 Bs/USD)
        ExchangeRate::updateOrCreate(
            ['date' => now()->toDateString(), 'currency_from' => 'VES', 'currency_to' => 'USD'],
            ['user_id' => $user->id, 'rate' => 165.5000, 'source' => 'official']
        );

        // 3. Default Categories
        $incomeCategories = [
            ['name' => 'Venta de Productos', 'type' => 'income', 'color' => '#10b981'],
            ['name' => 'Servicios Profesionales', 'type' => 'income', 'color' => '#06b6d4'],
            ['name' => 'Suscripciones', 'type' => 'income', 'color' => '#3b82f6'],
            ['name' => 'Otros Ingresos', 'type' => 'income', 'color' => '#8b5cf6'],
        ];

        $expenseCategories = [
            ['name' => 'Materiales y Suministros', 'type' => 'expense', 'color' => '#f59e0b'],
            ['name' => 'Servicios y Licencias', 'type' => 'expense', 'color' => '#ef4444'],
            ['name' => 'Nómina y Honorarios', 'type' => 'expense', 'color' => '#ec4899'],
            ['name' => 'Transporte y Viáticos', 'type' => 'expense', 'color' => '#f97316'],
            ['name' => 'Software y Herramientas', 'type' => 'expense', 'color' => '#6366f1'],
            ['name' => 'Impuestos y Tasas', 'type' => 'expense', 'color' => '#64748b'],
            ['name' => 'Otros Gastos', 'type' => 'expense', 'color' => '#475569'],
        ];

        foreach (array_merge($incomeCategories, $expenseCategories) as $cat) {
            Category::firstOrCreate(
                ['user_id' => $user->id, 'name' => $cat['name']],
                ['type' => $cat['type'], 'color' => $cat['color'], 'is_active' => true]
            );
        }

        // 4. Accounts (USD and VES)
        $bankAccountUsd = Account::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'Cuenta USD Banesco Panama'],
            [
                'type' => 'bank',
                'currency' => 'USD',
                'initial_balance' => 8500.00,
                'current_balance' => 8500.00,
                'is_active' => true,
            ]
        );

        $bankAccountVes = Account::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'Banesco Venezuela (VES)'],
            [
                'type' => 'bank',
                'currency' => 'VES',
                'initial_balance' => 500000.00,
                'current_balance' => 500000.00,
                'is_active' => true,
            ]
        );

        $cashAccountUsd = Account::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'Caja Efectivo USD'],
            [
                'type' => 'cash',
                'currency' => 'USD',
                'initial_balance' => 1200.00,
                'current_balance' => 1200.00,
                'is_active' => true,
            ]
        );

        // 5. Customers & Suppliers
        $customer1 = Customer::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'ACME Corporation'],
            ['tax_id' => 'J-12345678-0', 'email' => 'billing@acme.corp', 'phone' => '+58 412-5550192', 'address' => 'Caracas, Venezuela']
        );

        $customer2 = Customer::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'Inversiones Mercantiles Caroní'],
            ['tax_id' => 'J-98765432-1', 'email' => 'admin@caroni.com', 'phone' => '+58 414-5550841', 'address' => 'Valencia, Venezuela']
        );

        $supplier1 = Supplier::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'Office Depot Venezuela'],
            ['tax_id' => 'J-30495821-4', 'email' => 'facturas@officedepot.com.ve', 'phone' => '+58 212-5551234', 'address' => 'Caracas']
        );

        $supplier2 = Supplier::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'Amazon Web Services'],
            ['tax_id' => 'AWS-INT-001', 'email' => 'billing@aws.com', 'phone' => '+1 800-201-9090', 'address' => 'USA']
        );

        $saleCategory = Category::where('name', 'Venta de Productos')->first();
        $serviceCategory = Category::where('name', 'Servicios Profesionales')->first();
        $suppliesCategory = Category::where('name', 'Materiales y Suministros')->first();
        $softwareCategory = Category::where('name', 'Software y Herramientas')->first();

        $rateService = new ExchangeRateService();

        // 6. Sample Movements in USD and VES
        // USD Income
        $m1Calc = $rateService->calculateUsdEquivalent(2500.00, 'USD', null, now()->subDays(2)->toDateString());
        Movement::firstOrCreate(
            ['user_id' => $user->id, 'reference' => 'FAC-00231'],
            [
                'type' => 'income',
                'date' => now()->subDays(2)->format('Y-m-d'),
                'amount' => 2500.00,
                'currency' => 'USD',
                'exchange_rate' => $m1Calc['exchange_rate'],
                'exchange_rate_source' => $m1Calc['exchange_rate_source'],
                'amount_usd' => $m1Calc['amount_usd'],
                'description' => 'Pago de consultoría mensual USD',
                'customer_id' => $customer1->id,
                'category_id' => $serviceCategory?->id,
                'account_id' => $bankAccountUsd->id,
                'status' => 'confirmed',
            ]
        );

        // VES Expense with Daily Rate (160 Bs/USD historical)
        $vesAmount = 100000.00;
        $vesRate = 160.0000;
        $m2Calc = $rateService->calculateUsdEquivalent($vesAmount, 'VES', $vesRate, now()->subDays(1)->toDateString());
        Movement::firstOrCreate(
            ['user_id' => $user->id, 'reference' => 'INV-12345'],
            [
                'type' => 'expense',
                'date' => now()->subDays(1)->format('Y-m-d'),
                'amount' => $vesAmount,
                'currency' => 'VES',
                'exchange_rate' => $vesRate,
                'exchange_rate_source' => 'daily',
                'amount_usd' => $m2Calc['amount_usd'], // 625.00 USD
                'description' => 'Compra de insumos de oficina en Bolívares (Bs. 100,000)',
                'supplier_id' => $supplier1->id,
                'category_id' => $suppliesCategory?->id,
                'account_id' => $bankAccountVes->id,
                'status' => 'confirmed',
            ]
        );

        // VES Expense with Custom Rate (175 Bs/USD agreed rate)
        $customVesAmount = 87500.00;
        $customRate = 175.0000;
        $m3Calc = $rateService->calculateUsdEquivalent($customVesAmount, 'VES', $customRate, now()->toDateString());
        Movement::firstOrCreate(
            ['user_id' => $user->id, 'reference' => 'INV-CUSTOM-99'],
            [
                'type' => 'expense',
                'date' => now()->format('Y-m-d'),
                'amount' => $customVesAmount,
                'currency' => 'VES',
                'exchange_rate' => $customRate,
                'exchange_rate_source' => 'custom',
                'amount_usd' => $m3Calc['amount_usd'], // 500.00 USD
                'description' => 'Pago de viáticos a tasa personalizada acordada 175 Bs/USD',
                'supplier_id' => $supplier1->id,
                'category_id' => $suppliesCategory?->id,
                'account_id' => $bankAccountVes->id,
                'status' => 'confirmed',
            ]
        );

        // 7. Receivables & Payables
        Receivable::firstOrCreate(
            ['user_id' => $user->id, 'document_number' => 'FAC-00232'],
            [
                'customer_id' => $customer2->id,
                'issue_date' => now()->subDays(10)->format('Y-m-d'),
                'due_date' => now()->addDays(20)->format('Y-m-d'),
                'currency' => 'USD',
                'total_amount' => 4000.00,
                'paid_amount' => 0.00,
                'balance' => 4000.00,
                'exchange_rate' => 1.0000,
                'amount_usd' => 4000.00,
                'status' => 'pending',
                'notes' => 'Factura en USD por desarrollo de software',
            ]
        );

        Payable::firstOrCreate(
            ['user_id' => $user->id, 'document_number' => 'BILL-VES-101'],
            [
                'supplier_id' => $supplier1->id,
                'issue_date' => now()->subDays(5)->format('Y-m-d'),
                'due_date' => now()->addDays(15)->format('Y-m-d'),
                'currency' => 'VES',
                'total_amount' => 331000.00,
                'paid_amount' => 0.00,
                'balance' => 331000.00,
                'exchange_rate' => 165.5000,
                'amount_usd' => 2000.00,
                'status' => 'pending',
                'notes' => 'Factura en Bolívares por mobiliario',
            ]
        );

        // Recalculate account balances
        $bankAccountUsd->recalculateBalance();
        $bankAccountVes->recalculateBalance();
        $cashAccountUsd->recalculateBalance();
    }
}
