<?php

namespace App\Repositories\Dashboard\Invoice;

use App\Models\Invoice;
use Illuminate\Pagination\LengthAwarePaginator;

interface InvoiceRepositoryInterface
{
    public function index($request): LengthAwarePaginator;
    public function show($id): Invoice;
    public function store(array $data): Invoice;
    public function update($id, array $data): Invoice;
    public function destroy($id): Invoice;
}
