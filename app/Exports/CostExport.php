<?php

namespace App\Exports;

use App\Models\Cost;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CostExport implements FromCollection, WithHeadings
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Cost::query();

        if (!empty($this->filters)) {
            $query->filter($this->filters); // pastikan kamu punya scopeFilter di model Cost
        }
        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query->where('company_id', $mainCompany->id);

        return $query->get([
            'company',
            'project_id',
            'due_date',
            'description',
            'type',
            'amount',
            'percentage',
            'vat_amount',
            'total_amount',
            'notes',
            'status',
        ]);
    }

    public function headings(): array
    {
        return [
            'Company',
            'Project ID',
            'Due Date',
            'Description',
            'Type',
            'Amount',
            'Percentage',
            'VAT Amount',
            'Total Amount',
            'Notes',
            'Status',
        ];
    }
}
