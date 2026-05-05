<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerService
{
    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return Customer::query()->latest()->paginate($perPage);
    }

    public function get(Customer $customer): Customer
    {
        return $customer;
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
        return $customer->transactions()->with(['cashier', 'items'])->latest()->paginate($perPage);
    }
}
