<?php

namespace App\Livewire\Tables;

use App\Models\PackageTypePricing;
use Illuminate\Support\Facades\Auth;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;

class PackageTypePriceTable extends BaseTableComponent
{
    protected $model = PackageTypePricing::class;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        return PackageTypePricing::with('package_type')
            ->where('vendor_id', Auth::user()->vendor_id);
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable(),
            Column::make('Package Type', 'package_type.name')->searchable(),
            Column::make('Max Booking Days', 'max_booking_days')->sortable(),
            Column::make('Base Price', 'base_price')
                ->format(fn ($value, $row, Column $column) => view('components.table.price', ['model' => $row]))
                ->sortable()->html(),
            Column::make('Price for Package', 'size_price')
                ->format(fn ($value, $row, Column $column) => view('components.table.price', ['model' => $row]))
                ->sortable()->html(),
            Column::make('Distance Price', 'distance_price')
                ->format(fn ($value, $row, Column $column) => view('components.table.price', ['model' => $row]))
                ->sortable()->html(),
            Column::make('Auto Ready', 'auto_assignment')
                ->format(fn ($value, $row, Column $column) => view('components.table.bool', ['model' => $row]))
                ->sortable()->html(),
            Column::make('Extra fields', 'field_required')
                ->format(fn ($value, $row, Column $column) => view('components.table.bool', ['model' => $row]))
                ->sortable()->html(),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.actions', ['model' => $row]))
                ->html(),
        ];
    }
}
