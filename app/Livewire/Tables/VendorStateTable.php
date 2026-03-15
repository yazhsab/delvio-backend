<?php

namespace App\Livewire\Tables;

use App\Models\StateVendor;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class VendorStateTable extends BaseTableComponent
{
    protected $model = StateVendor::class;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        return StateVendor::with('state.country', 'vendor')
            ->where('vendor_id', Auth::user()->vendor_id);
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable(),
            Column::make('Name', 'state.name')->searchable()->sortable(),
            Column::make('Country', 'state.country.name')->searchable(),
            Column::make('Active', 'is_active')
                ->format(fn ($value, $row, Column $column) => view('components.table.active', ['model' => $row]))
                ->html(),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.actions', ['model' => $row]))
                ->html(),
        ];
    }
}
