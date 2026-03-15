<?php

namespace App\Livewire\Tables;

use App\Models\City;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;

class CityTable extends BaseTableComponent
{
    protected $model = City::class;

    public function configure(): void
    {
        parent::configure();
        $this->setPerPage(100);
    }

    public function builder(): Builder
    {
        return City::with('state.country');
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable(),
            Column::make('Name', 'name')->searchable()->sortable(),
            Column::make('State', 'state.name')->searchable(),
            Column::make('Country', 'state.country.name')->searchable(),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.edit', ['model' => $row]))
                ->html(),
        ];
    }
}
