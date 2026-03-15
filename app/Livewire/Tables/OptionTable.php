<?php

namespace App\Livewire\Tables;

use App\Models\Option;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class OptionTable extends BaseTableComponent
{
    protected $model = Option::class;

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
        if (!Auth::user()->hasRole('manager')) {
            return Option::with('product.vendor', 'option_group');
        } else {
            return Option::with('product.vendor', 'option_group')
                ->where('vendor_id', Auth::user()->vendor_id);
        }
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable(),
            Column::make('Image')
                ->label(fn ($row, Column $column) => view('components.table.image_sm', ['model' => $row]))
                ->html(),
            Column::make('Name', 'name')->searchable()->sortable(),
            Column::make('Price', 'price')
                ->format(fn ($value, $row, Column $column) => view('components.table.price', ['model' => $row]))
                ->searchable()->sortable()->html(),
            Column::make('Option Group', 'option_group.name')->searchable()->sortable(),
            Column::make('Product', 'product.name')->searchable()->sortable(),
            Column::make('Vendor', 'product.vendor.name')->searchable(),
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
