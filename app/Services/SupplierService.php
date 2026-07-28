<?php

namespace App\Services;

use App\Models\Supplier;

class SupplierService extends BaseService
{
    protected array $searchable = ['name', 'email', 'phone'];
    protected array $sortable   = ['name', 'email', 'created_at', 'updated_at'];

    protected function model(): string
    {
        return Supplier::class;
    }

    public function create(array $data): Supplier
    {
        return Supplier::create($data);
    }

    public function update(Supplier $supplier, array $data): Supplier
    {
        $supplier->update($data);
        return $supplier;
    }

    public function delete(Supplier $supplier): void
    {
        $supplier->delete();
    }
}
