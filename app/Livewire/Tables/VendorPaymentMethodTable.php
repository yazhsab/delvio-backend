<?php

namespace App\Livewire\Tables;

use App\Models\VendorPaymentMethod;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class VendorPaymentMethodTable extends BaseTableComponent
{
    protected $model = VendorPaymentMethod::class;

    public function configure(): void
    {
        parent::configure();
        $this->setDefaultSort('payment_method_id', 'asc');
    }

    public function builder(): Builder
    {
        return VendorPaymentMethod::with('payment_method')
            ->where('vendor_id', Auth::user()->vendor_id);
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'payment_method.id')->sortable(),
            Column::make('Name', 'payment_method.name')->searchable(),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.delete', ['model' => $row]))
                ->html(),
        ];
    }
}
