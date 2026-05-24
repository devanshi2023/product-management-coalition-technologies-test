<?php

namespace App\Repositories;

use App\Interfaces\ProductRepositoryInterface;
use Illuminate\Support\Str;

class ProductRepository implements ProductRepositoryInterface
{
    private string $filePath;

    public function __construct()
    {
        $this->filePath = storage_path('app/products.json');

        if (!is_dir(dirname($this->filePath))) {
            mkdir(dirname($this->filePath), 0755, true);
        }

        if (! file_exists($this->filePath)) {
            file_put_contents($this->filePath, json_encode([]));
        }
    }

    public function getAll(): array
    {
        $products = json_decode(file_get_contents($this->filePath), true) ?: [];

        usort($products, function ($a, $b) {
            return strtotime($b['datetime']) <=> strtotime($a['datetime']);
        });

        return $products;
    }

    public function store(array $data): array
    {
        $products = $this->getAll();

        $data['id'] = (string) Str::uuid();
        $data['datetime'] = now()->format('Y-m-d H:i:s');

        $products[] = $data;

        $this->save($products);

        return $data;
    }

    public function update($id, array $data): ?array
    {
        $products = $this->getAll();
        $updatedProduct = null;

        foreach ($products as &$product) {
            if ($product['id'] == $id) {
                $product['product_name'] = $data['product_name'];
                $product['quantity'] = $data['quantity'];
                $product['price'] = $data['price'];
                $updatedProduct = $product;
                break;
            }
        }

        $this->save($products);

        return $updatedProduct;
    }

    private function save(array $products): void
    {
        file_put_contents($this->filePath, json_encode(array_values($products), JSON_PRETTY_PRINT));
    }
}
