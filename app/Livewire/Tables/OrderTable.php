<?php

namespace App\Livewire\Tables;

use App\Models\Order;
use App\Models\User;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class OrderTable extends BaseTableComponent
{
    protected $model = Order::class;

    public function configure(): void
    {
        parent::configure();
        $this->setDefaultSort('updated_at', 'desc');
    }

    public function builder(): Builder
    {
        $user = User::find(Auth::id());
        if ($user->hasRole('admin')) {
            return Order::fullData();
        } elseif ($user->hasRole('city-admin')) {
            return Order::with('vendor')->whereHas("vendor", function ($query) {
                return $query->where('creator_id', Auth::id());
            })->fullData();
        } else {
            return Order::fullData()->where('orders.vendor_id', Auth::user()->vendor_id);
        }
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable(),
            Column::make('Code', 'code')->searchable()->sortable(),
            Column::make('User', 'user.name')->searchable()->sortable(),
            Column::make('Status', 'status')->searchable()->sortable(),
            Column::make('Payment Status', 'payment_status')->searchable()->sortable(),
            Column::make('Total', 'total')
                ->format(fn ($value, $row, Column $column) => view('components.table.order-total', ['model' => $row]))
                ->searchable()->sortable()->html(),
            Column::make('Method', 'payment_method.name')->searchable(),
            Column::make('Type')
                ->label(fn ($row, Column $column) => $row->formatted_type),
            Column::make('Created At', 'created_at')->sortable()->format(fn ($value) => $value ? $value->format('d M Y') : ''),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.order_actions', ['model' => $row]))
                ->html(),
        ];
    }
}
