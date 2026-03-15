<?php

namespace App\Livewire\Tables;

use App\Models\DeliveryAddress;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;

class DeliveryAddressTable extends BaseTableComponent
{
    protected $model = DeliveryAddress::class;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        return DeliveryAddress::with('user');
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->searchable(),
            Column::make('Name', 'name')->searchable(),
            Column::make('Address', 'address')->searchable(),
            Column::make('Latitude', 'latitude'),
            Column::make('Longitude', 'longitude'),
            Column::make('User', 'user.name')->searchable(),
            Column::make('Created At', 'created_at')->sortable()->format(fn ($value) => $value ? $value->format('d M Y') : ''),
        ];
    }
}
