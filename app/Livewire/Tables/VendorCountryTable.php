<?php

namespace App\Livewire\Tables;

use App\Models\CountryVendor;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class VendorCountryTable extends BaseTableComponent
{
    protected $model = CountryVendor::class;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        return CountryVendor::with('country', 'vendor')
            ->where('vendor_id', Auth::user()->vendor_id);
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable(),
            Column::make('Name', 'country.name')->searchable()->sortable(),
            Column::make('Active', 'is_active')
                ->format(fn ($value, $row, Column $column) => view('components.table.active', ['model' => $row]))
                ->html(),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.actions', ['model' => $row]))
                ->html(),
        ];
    }
}
