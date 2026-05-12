<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = $this->createCategories();
        $suppliers = Supplier::factory()->count(80)->create();
        $users = User::factory()->count(1000)->create();

        $products = Product::factory()
            ->count(1000)
            ->state(fn () => [
                'category_id' => $categories->random()->id,
            ])
            ->create();

        $this->attachSuppliersToProducts($products, $suppliers);
        $this->createAddresses($users);
        $this->createOrdersWithItemsAndPayments($users, $products);
        $this->createReviews($users, $products);
    }

    private function createCategories(): Collection
    {
        $names = [
            'Electronics',
            'Computers',
            'Mobile Devices',
            'Home Appliances',
            'Kitchen',
            'Fashion',
            'Shoes',
            'Sports',
            'Books',
            'Toys',
            'Beauty',
            'Health',
            'Office',
            'Gaming',
            'Automotive',
            'Garden',
            'Pets',
            'Music',
            'Travel',
            'Groceries',
        ];

        return collect($names)->map(fn (string $name) => Category::factory()->create([
            'name' => $name,
            'description' => fake()->sentence(12),
            'is_active' => true,
        ]));
    }

    private function attachSuppliersToProducts(Collection $products, Collection $suppliers): void
    {
        $products->each(function (Product $product) use ($suppliers): void {
            $selectedSuppliers = $suppliers->random(3);

            $product->suppliers()->attach(
                $selectedSuppliers->mapWithKeys(fn (Supplier $supplier) => [
                    $supplier->id => [
                        'supply_price' => max(1, (float) $product->price * fake()->randomFloat(2, 0.45, 0.85)),
                        'lead_time_days' => fake()->numberBetween(1, 14),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ])->all()
            );
        });
    }

    private function createAddresses(Collection $users): void
    {
        $users->each(function (User $user): void {
            $addressCount = fake()->numberBetween(1, 2);

            Address::factory()
                ->count($addressCount)
                ->sequence(fn ($sequence) => ['is_default' => $sequence->index === 0])
                ->create(['user_id' => $user->id]);
        });
    }

    private function createOrdersWithItemsAndPayments(Collection $users, Collection $products): void
    {
        Order::factory()
            ->count(2500)
            ->state(fn () => ['user_id' => $users->random()->id])
            ->create()
            ->each(function (Order $order) use ($products): void {
                $total = 0;
                $itemCount = fake()->numberBetween(2, 4);

                $products->random($itemCount)->each(function (Product $product) use ($order, &$total): void {
                    $quantity = fake()->numberBetween(1, 5);
                    $unitPrice = (float) $product->price;
                    $subtotal = $quantity * $unitPrice;

                    OrderItem::factory()->create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'subtotal' => $subtotal,
                    ]);

                    $total += $subtotal;
                });

                $order->update(['total' => $total]);

                Payment::factory()->create([
                    'order_id' => $order->id,
                    'amount' => $total,
                    'status' => in_array($order->status, ['paid', 'completed'], true) ? 'approved' : 'pending',
                    'paid_at' => in_array($order->status, ['paid', 'completed'], true) ? $order->ordered_at : null,
                ]);
            });
    }

    private function createReviews(Collection $users, Collection $products): void
    {
        Review::factory()
            ->count(3000)
            ->state(fn () => [
                'user_id' => $users->random()->id,
                'product_id' => $products->random()->id,
            ])
            ->create();
    }
}

