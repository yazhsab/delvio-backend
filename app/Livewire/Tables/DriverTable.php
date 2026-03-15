<?php

namespace App\Livewire\Tables;

use App\Models\User;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class DriverTable extends BaseTableComponent
{
    protected $model = User::class;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        return User::role('driver')->where('vendor_id', Auth::user()->vendor_id);
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->searchable()->sortable(),
            Column::make('Image')
                ->label(fn ($row, Column $column) => view('components.table.image_sm', ['model' => $row]))
                ->html(),
            Column::make('Name', 'name')->searchable()->sortable(),
            Column::make('Email', 'email')->searchable()->sortable(),
            Column::make('Phone', 'phone')->searchable()->sortable(),
            Column::make('Wallet')
                ->label(fn ($row, Column $column) => view('components.table.wallet', ['model' => $row]))
                ->html(),
            Column::make('Commission(%)', 'commission'),
            Column::make('Role')
                ->label(fn ($row, Column $column) => $row->role_name),
            Column::make('Created At', 'created_at')->sortable()->format(fn ($value) => $value ? $value->format('d M Y') : ''),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.actions', ['model' => $row]))
                ->html(),
        ];
    }
}
