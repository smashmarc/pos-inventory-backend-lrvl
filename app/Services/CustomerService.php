<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerService extends BaseService
{
    protected array $searchable = ['name', 'email', 'phone'];
    protected array $sortable   = ['name', 'email', 'created_at', 'updated_at'];

    protected function model(): string
    {
        return Customer::class;
    }

    public function create(array $data): Customer
    {
        return Customer::create($data);
    }

    public function update(Customer $customer, array $data): Customer
    {
        $customer->update($data);
        return $customer;
    }

    public function delete(Customer $customer): void
    {
        $customer->delete();
    }

    public function transactions(Customer $customer, int $perPage = 15): LengthAwarePaginator
    {
        return $this->paginateRelation($customer, 'transactions', $perPage, with: ['cashier', 'items']);
    }
}
