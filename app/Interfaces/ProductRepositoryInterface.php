<?php

namespace App\Interfaces;

interface ProductRepositoryInterface
{
    public function getAll(): array;

    public function store(array $data): array;

    public function update($id, array $data): ?array;
}
