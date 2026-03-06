<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Contact;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class SalesOrderSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $companies = Company::all();
        $contacts = Contact::all();

        if ($users->isEmpty() || $companies->isEmpty()) {
            $this->command->warn('Need users and companies first. Run other seeders.');
            return;
        }

        $products = [
            ['name' => 'Carrot Baton Peeled', 'sku' => 'VEG-001', 'price' => 4.50, 'unit' => 'kg'],
            ['name' => 'Potato Peeled Processing', 'sku' => 'VEG-002', 'price' => 3.80, 'unit' => 'kg'],
            ['name' => '220g Fried Fortune Tofu', 'sku' => 'TFU-001', 'price' => 6.20, 'unit' => 'pcs'],
            ['name' => 'Fresh Salmon Fillet', 'sku' => 'SEA-001', 'price' => 28.50, 'unit' => 'kg'],
            ['name' => 'Angus Beef Striploin', 'sku' => 'MEA-001', 'price' => 42.00, 'unit' => 'kg'],
            ['name' => 'Chicken Breast Skinless', 'sku' => 'MEA-002', 'price' => 12.80, 'unit' => 'kg'],
            ['name' => 'Mixed Salad Leaves', 'sku' => 'VEG-003', 'price' => 8.50, 'unit' => 'kg'],
            ['name' => 'Basmati Rice 5kg', 'sku' => 'GRN-001', 'price' => 15.00, 'unit' => 'bag'],
            ['name' => 'Extra Virgin Olive Oil 5L', 'sku' => 'OIL-001', 'price' => 32.00, 'unit' => 'bottle'],
            ['name' => 'Parmesan Cheese Wedge', 'sku' => 'DAI-001', 'price' => 18.90, 'unit' => 'kg'],
            ['name' => 'Arborio Risotto Rice', 'sku' => 'GRN-002', 'price' => 9.50, 'unit' => 'kg'],
            ['name' => 'Tiger Prawns Raw 16/20', 'sku' => 'SEA-002', 'price' => 35.00, 'unit' => 'kg'],
            ['name' => 'Organic Eggs Free Range', 'sku' => 'DAI-002', 'price' => 7.50, 'unit' => 'dozen'],
            ['name' => 'Sourdough Bread Loaf', 'sku' => 'BKY-001', 'price' => 6.80, 'unit' => 'loaf'],
            ['name' => 'Fresh Basil Bunch', 'sku' => 'HRB-001', 'price' => 3.20, 'unit' => 'bunch'],
            ['name' => 'San Marzano Tomatoes 2.5kg', 'sku' => 'CAN-001', 'price' => 8.90, 'unit' => 'can'],
        ];

        $deliveryRoutes = ['CBD Route', 'North Route', 'South Route', 'East Route', 'West Route', 'Inner West', 'Northern Beaches'];
        $channels = ['Web', 'Phone', 'Email', 'App'];
        $confirmedStatuses = ['confirmed', 'unconfirmed'];
        $packingStatuses = ['packed', 'partially_packed', 'unpacked'];
        $adminComments = [
            'use carrot baton and potato peeled processing.',
            'ONLY USE 220g FRIED FORUNE TOFU',
            'Check stock availability before packing',
            'Customer prefers organic produce only',
            null, null, null,
        ];
        $orderNotes = [
            'Rush order — needs priority handling',
            'Customer requested specific brand',
            'Deliver before 10am',
            'Call 30 min before delivery',
            null, null, null,
        ];
        $itemComments = [
            'Sub with similar if out of stock',
            'No substitutions allowed',
            'Fresh only — no frozen',
            null, null,
        ];

        $baseDate = now();

        for ($i = 0; $i < 48; $i++) {
            $company = $companies->random();
            $contact = $contacts->where('company_id', $company->id)->first() ?? $contacts->random();
            $user = $users->random();
            $status = ['pending', 'processing', 'delivered', 'cancelled'][array_rand(['pending', 'processing', 'delivered', 'cancelled'])];

            $createdAt = $baseDate->copy()->subDays(rand(0, 30))->subHours(rand(0, 12));
            $deliveryDate = $createdAt->copy()->addDays(rand(0, 3));

            $numItems = rand(2, 5);
            $selectedProducts = collect($products)->random($numItems);
            $totalAmount = 0;
            $itemsData = [];
            foreach ($selectedProducts as $product) {
                $qty = rand(1, 10) + (rand(0, 1) ? rand(1, 9) / 10 : 0);
                $lineTotal = round($product['price'] * $qty, 2);
                $totalAmount += $lineTotal;
                $itemsData[] = [
                    'product_name' => $product['name'],
                    'sku' => $product['sku'],
                    'unit_price' => $product['price'],
                    'quantity' => $qty,
                    'unit' => $product['unit'],
                    'total_price' => $lineTotal,
                ];
            }

            $order = SalesOrder::create([
                'company_id' => $company->id,
                'contact_id' => $contact->id,
                'user_id' => $user->id,
                'order_number' => sprintf('SO-%d', 747100 + $i + 1),
                'invoice_number' => sprintf('INV%d', 1046600 + $i + 1),
                'invoice_printed' => $i % 3 !== 0,
                'status' => $status,
                'confirmed_status' => $confirmedStatuses[array_rand($confirmedStatuses)],
                'packing_status' => $packingStatuses[array_rand($packingStatuses)],
                'total_amount' => round($totalAmount, 2),
                'is_favorite' => $i % 6 === 0,
                'is_vip' => $i % 5 === 0,
                'assigned_to' => $i % 4 === 0 ? null : $user->name,
                'is_second_run' => $i % 7 === 0,
                'needs_price_sync' => $i % 9 === 0,
                'additional_notes' => $orderNotes[array_rand($orderNotes)],
                'order_notes' => $orderNotes[array_rand($orderNotes)],
                'item_comments' => $itemComments[array_rand($itemComments)],
                'admin_comments' => $adminComments[array_rand($adminComments)],
                'delivery_route' => $deliveryRoutes[array_rand($deliveryRoutes)],
                'source_channel' => $channels[array_rand($channels)],
                'delivery_date' => $deliveryDate->toDateString(),
                'delivered_at' => $status === 'delivered' ? $deliveryDate->copy()->addHours(rand(1, 8)) : null,
                'cancelled_at' => $status === 'cancelled' ? $createdAt->copy()->addHours(rand(1, 24)) : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            foreach ($itemsData as $item) {
                $order->items()->create($item);
            }
        }

        $this->command->info('Created 48 sample sales orders with items.');
    }
}
