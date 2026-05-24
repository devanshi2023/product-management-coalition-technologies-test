<?php

namespace App\Services;

use App\Interfaces\ProductRepositoryInterface;

class ProductService
{
    protected $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getProducts(): array
    {
        return $this->productRepository->getAll();
    }

    public function storeProduct(array $data): array
    {
        return $this->productRepository->store($data);
    }

    public function updateProduct($id, array $data): ?array
    {
        return $this->productRepository->update($id, $data);
    }
}
