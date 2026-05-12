<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Console\Command;

class EloquentDemo extends Command
{
    protected $signature = 'demo:eloquent';

    protected $description = 'Ejecuta consultas Eloquent del dominio de tienda online.';

    public function handle(): int
    {
        $this->info('Consulta 1: productos activos con categoria, filtrados por precio y ordenados de mayor a menor.');
        $activeProducts = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('price', '>=', 100)
            ->orderByDesc('price')
            ->limit(5)
            ->get();

        $this->table(
            ['Producto', 'Categoria', 'Precio', 'Stock'],
            $activeProducts->map(fn (Product $product) => [
                $product->name,
                $product->category?->name,
                $product->price,
                $product->stock,
            ])
        );

        $this->info('Consulta 2: usuarios con sus ordenes usando eager loading.');
        $usersWithOrders = User::query()
            ->with(['orders' => fn ($query) => $query->latest('ordered_at')])
            ->withCount('orders')
            ->has('orders')
            ->orderByDesc('orders_count')
            ->limit(5)
            ->get();

        $this->table(
            ['Usuario', 'Email', 'Cantidad de ordenes', 'Ultima orden'],
            $usersWithOrders->map(fn (User $user) => [
                $user->name,
                $user->email,
                $user->orders_count,
                optional($user->orders->first()?->ordered_at)->format('Y-m-d'),
            ])
        );

        $this->info('Consulta 3: ordenes completadas con items y productos relacionados.');
        // Se usa eager loading con with('items.product') para evitar el problema N+1,
        // porque se consultan varias ordenes y luego se accede a los productos de cada item.
        $completedOrders = Order::query()
            ->with(['user', 'items.product', 'payment'])
            ->where('status', 'completed')
            ->where('total', '>', 0)
            ->orderByDesc('ordered_at')
            ->limit(5)
            ->get();

        $this->table(
            ['Orden', 'Cliente', 'Items', 'Total', 'Pago'],
            $completedOrders->map(fn (Order $order) => [
                $order->id,
                $order->user?->name,
                $order->items->map(fn ($item) => $item->product?->name.' x'.$item->quantity)->join(', '),
                $order->total,
                $order->payment?->status,
            ])
        );

        $this->info('Consulta 4: productos con promedio de reviews mayor o igual a 4.');
        $wellReviewedProducts = Product::query()
            ->withAvg('reviews', 'rating')
            ->whereIn('id', Review::query()
                ->select('product_id')
                ->groupBy('product_id')
                ->havingRaw('AVG(rating) >= ?', [4]))
            ->orderByDesc('reviews_avg_rating')
            ->limit(5)
            ->get();

        $this->table(
            ['Producto', 'Precio', 'Promedio reviews'],
            $wellReviewedProducts->map(fn (Product $product) => [
                $product->name,
                $product->price,
                round((float) $product->reviews_avg_rating, 2),
            ])
        );

        $this->info('Consulta 5: proveedores activos con sus productos ordenados por nombre.');
        $suppliersWithProducts = Supplier::query()
            ->with(['products' => fn ($query) => $query->orderBy('name')])
            ->where('is_active', true)
            ->has('products')
            ->orderBy('name')
            ->limit(5)
            ->get();

        $this->table(
            ['Proveedor', 'Email', 'Productos'],
            $suppliersWithProducts->map(fn (Supplier $supplier) => [
                $supplier->name,
                $supplier->email,
                $supplier->products->take(3)->pluck('name')->join(', '),
            ])
        );

        $this->info('Consulta 6: usuarios que tienen mas de 3 ordenes.');
        $frequentCustomers = User::query()
            ->withCount('orders')
            ->has('orders', '>', 3)
            ->orderByDesc('orders_count')
            ->limit(5)
            ->get();

        $this->table(
            ['Usuario', 'Email', 'Ordenes'],
            $frequentCustomers->map(fn (User $user) => [
                $user->name,
                $user->email,
                $user->orders_count,
            ])
        );

        return self::SUCCESS;
    }
}
