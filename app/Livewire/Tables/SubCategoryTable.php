<?php

namespace App\Livewire\Tables;

use App\Models\Subcategory;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;

class SubCategoryTable extends BaseTableComponent
{
    protected $model = Subcategory::class;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        return Subcategory::with('category');
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->searchable()->sortable(),
            Column::make('Category', 'category.name'),
            Column::make('Name', 'name')->searchable()->sortable(),
            Column::make('Image')
                ->label(fn ($row, Column $column) => view('components.table.image_md', ['model' => $row]))
                ->html(),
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
