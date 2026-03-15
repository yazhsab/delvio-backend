<?php

namespace App\Livewire\Tables;

use App\Models\State;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;

class StateTable extends BaseTableComponent
{
    protected $model = State::class;

    public function configure(): void
    {
        parent::configure();
        $this->setPerPage(20);
    }

    public function builder(): Builder
    {
        return State::with('country');
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable(),
            Column::make('Name', 'name')->searchable()->sortable(),
            Column::make('Country', 'country.name')->searchable(),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.edit', ['model' => $row]))
                ->html(),
        ];
    }
}
