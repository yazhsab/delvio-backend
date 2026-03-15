<?php

namespace App\Livewire\Tables;

use App\Models\Favourite;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;

class FavouriteTable extends BaseTableComponent
{
    protected $model = Favourite::class;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        return Favourite::with('user', 'product');
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->searchable()->sortable(),
            Column::make('Product', 'product.name')->searchable()->sortable(),
            Column::make('User', 'user.name')->searchable()->sortable(),
        ];
    }
}
