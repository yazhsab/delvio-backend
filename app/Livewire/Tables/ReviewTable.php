<?php

namespace App\Livewire\Tables;

use App\Models\Review;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;

class ReviewTable extends BaseTableComponent
{
    protected $model = Review::class;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        return Review::with('user', 'driver', 'vendor');
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->searchable()->sortable(),
            Column::make('Vendor', 'vendor.name')->searchable()->sortable(),
            Column::make('User', 'user.name')->searchable()->sortable(),
            Column::make('Driver', 'driver.name')->searchable()->sortable(),
            Column::make('Rating', 'rating')->sortable(),
            Column::make('Review', 'review'),
            Column::make('Created At', 'created_at')->sortable()->format(fn ($value) => $value ? $value->format('d M Y') : ''),
        ];
    }
}
