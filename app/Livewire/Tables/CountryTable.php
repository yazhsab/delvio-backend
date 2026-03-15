<?php

namespace App\Livewire\Tables;

use App\Models\Country;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;

class CountryTable extends BaseTableComponent
{
    protected $model = Country::class;

    public function configure(): void
    {
        parent::configure();
        $this->setPerPage(40);
    }

    public function builder(): Builder
    {
        return Country::query();
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable(),
            Column::make('Name', 'name')->searchable()->sortable(),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.edit', ['model' => $row]))
                ->html(),
        ];
    }
}
