<?php

namespace App\Livewire\Tables;

use App\Models\Coupon;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;

class CouponTable extends BaseTableComponent
{
    protected $model = Coupon::class;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        $user = User::find(Auth::id());
        if ($user->hasRole('admin')) {
            return Coupon::with('products', 'vendors');
        } else {
            return Coupon::with('products', 'vendors')->where('creator_id', $user->id);
        }
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable(),
            Column::make('Code', 'code')->searchable()->sortable(),
            Column::make('Discount', 'discount')
                ->format(fn ($value, $row, Column $column) => view('components.table.coupon_discount_price', ['model' => $row]))
                ->searchable()->sortable()->html(),
            Column::make('Description', 'description')
                ->format(fn ($value, $row, Column $column) => view('components.table.short_description', ['model' => $row]))
                ->html(),
            Column::make('Expires On', 'expires_on')->sortable()
                ->format(fn ($value) => $value ? \Carbon\Carbon::parse($value)->format('d M Y') : ''),
            Column::make('Active', 'is_active')
                ->format(fn ($value, $row, Column $column) => view('components.table.active', ['model' => $row]))
                ->html(),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.coupon_actions', ['model' => $row]))
                ->html(),
        ];
    }
}
