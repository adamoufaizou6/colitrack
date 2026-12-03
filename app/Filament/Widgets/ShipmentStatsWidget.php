<?php

namespace App\Filament\Widgets;

use App\Models\Driver;
use App\Models\Shipment;
use App\Models\Truck;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ShipmentStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $total      = Shipment::count();
        $enRoute    = Shipment::where('current_status', 'en_route')->count();
        $livres     = Shipment::where('current_status', 'livre')->count();
        $enRetard   = Shipment::whereNotIn('current_status', ['livre', 'arrive'])
            ->whereNotNull('expected_arrival_date')
            ->whereDate('expected_arrival_date', '<', today())
            ->count();

        $camionsDispos  = Truck::where('status', 'disponible')->count();
        $chauffeursDispos = Driver::where('status', 'disponible')->count();

        return [
            Stat::make('Expéditions totales', $total)
                ->description('Toutes expéditions confondues')
                ->icon('heroicon-o-archive-box')
                ->color('primary'),

            Stat::make('En route', $enRoute)
                ->description('Actuellement en transit')
                ->icon('heroicon-o-truck')
                ->color('info'),

            Stat::make('Livrées', $livres)
                ->description('Expéditions terminées')
                ->icon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('En retard', $enRetard)
                ->description('Dépassé la date prévue')
                ->icon('heroicon-o-exclamation-triangle')
                ->color($enRetard > 0 ? 'danger' : 'success'),

            Stat::make('Camions disponibles', $camionsDispos)
                ->description('Sur ' . Truck::count() . ' camions')
                ->icon('heroicon-o-truck')
                ->color('warning'),

            Stat::make('Chauffeurs disponibles', $chauffeursDispos)
                ->description('Sur ' . Driver::count() . ' chauffeurs')
                ->icon('heroicon-o-user-group')
                ->color('warning'),
        ];
    }
}
