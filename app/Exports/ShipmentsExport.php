<?php

namespace App\Exports;

use App\Models\Shipment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ShipmentsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function title(): string
    {
        return 'Expéditions';
    }

    public function collection()
    {
        return Shipment::with(['truck', 'driver'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'N° Suivi',
            'Type',
            'Expéditeur',
            'Destinataire',
            'Téléphone dest.',
            'Origine',
            'Destination',
            'Statut',
            'Camion',
            'Chauffeur',
            'Date prévue',
            'En retard',
            'Date création',
        ];
    }

    public function map($shipment): array
    {
        return [
            $shipment->tracking_number,
            Shipment::$types[$shipment->type] ?? $shipment->type,
            $shipment->shipper_name,
            $shipment->recipient_name,
            $shipment->recipient_phone ?? '—',
            $shipment->origin,
            $shipment->destination,
            Shipment::$statuses[$shipment->current_status] ?? $shipment->current_status,
            $shipment->truck?->plate_number ?? '—',
            $shipment->driver?->name ?? '—',
            $shipment->expected_arrival_date?->format('d/m/Y') ?? '—',
            $shipment->is_late ? 'Oui' : 'Non',
            $shipment->created_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'EA580C']],
            ],
        ];
    }
}
