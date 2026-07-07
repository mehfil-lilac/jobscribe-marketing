<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LeadsExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Company Name',
            'Industry',
            'Location',
            'Lead Source',
            'Phone',
            'WhatsApp',
            'Address',
            'Contact Person Name',
            'Contact Person Phone',
            'Contact Person Address',
            'Status',
            'Created At',
        ];
    }

    public function map($lead): array
    {
        return [
            $lead->id,
            $lead->company_name,
            $lead->industry,
            $lead->location,
            $lead->lead_source,
            $lead->phone,
            $lead->whatsapp,
            $lead->address,
            $lead->contact_person_name,
            $lead->contact_person_phone,
            $lead->contact_person_address,
            $lead->status,
            $lead->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
