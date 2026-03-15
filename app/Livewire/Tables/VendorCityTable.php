<?php

namespace App\Livewire\Tables;

use App\Models\CityVendor;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class VendorCityTable extends BaseTableComponent
{
    protected $model = CityVendor::class;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        return CityVendor::with('city.state.country', 'vendor')
            ->where('vendor_id', Auth::user()->vendor_id);
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable(),
            Column::make('Name', 'city.name')->searchable()->sortable(),
            Column::make('State', 'city.state.name')->searchable(),
            Column::make('Country', 'city.state.country.name')->searchable(),
            Column::make('Active', 'is_active')
                ->format(fn ($value, $row, Column $column) => view('components.table.active', ['model' => $row]))
                ->html(),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.actions', ['model' => $row]))
                ->html(),
        ];
    }
}
