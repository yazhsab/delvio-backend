<?php

namespace App\Livewire\Tables;

use App\Models\Menu;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class MenuTable extends BaseTableComponent
{
    protected $model = Menu::class;

    public function mount(): void
    {
        if (!Auth::user()->hasRole('manager')) {
            $this->canManage = false;
        }
    }

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        if (Auth::user()->hasRole('manager')) {
            return Menu::where('vendor_id', Auth::user()->vendor_id);
        } else {
            return Menu::query();
        }
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->searchable()->sortable(),
            Column::make('Name', 'name')->searchable()->sortable(),
            Column::make('Active', 'is_active')
                ->format(fn ($value, $row, Column $column) => view('components.table.active', ['model' => $row]))
                ->html(),
            Column::make('Created At', 'created_at')->sortable()->format(fn ($value) => $value ? $value->format('d M Y') : ''),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.actions', ['model' => $row]))
                ->html(),
        ];
    }
}
