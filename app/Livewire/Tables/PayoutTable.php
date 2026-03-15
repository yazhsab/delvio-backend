<?php

namespace App\Livewire\Tables;

use App\Models\Payout;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class PayoutTable extends BaseTableComponent
{
    protected $model = Payout::class;
    public $type;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        $vendorId = Auth::user()->vendor_id;
        return Payout::with('user', 'earning.user', 'earning.vendor')
            ->when($this->type == "vendors", function ($query) {
                return $query->whereHas('earning', function ($query) {
                    return $query->whereNotNull('vendor_id')
                        ->when(Auth::user()->hasAnyRole('city-admin'), function ($query) {
                            return $query->whereHas("vendor", function ($query) {
                                return $query->where('creator_id', Auth::id());
                            });
                        });
                });
            }, function ($query) use ($vendorId) {
                return $query->whereHas('earning', function ($query) use ($vendorId) {
                    return $query->whereNotNull('user_id')
                        ->when($vendorId, function ($query) use ($vendorId) {
                            return $query->whereHas("user", function ($q) use ($vendorId) {
                                return $q->where('vendor_id', $vendorId);
                            });
                        })
                        ->when(Auth::user()->hasAnyRole('city-admin'), function ($query) {
                            return $query->whereHas("user", function ($query) {
                                return $query->where('creator_id', Auth::id());
                            });
                        });
                });
            });
    }

    public function columns(): array
    {
        $columns = [
            Column::make('ID', 'id')->sortable(),
            Column::make('Amount', 'amount')
                ->format(fn ($value, $row, Column $column) => view('components.table.price', ['model' => $row]))
                ->searchable()->sortable()->html(),
        ];

        if ($this->type == "vendors") {
            $columns[] = Column::make('Vendor', 'earning.vendor.name')->searchable();
        } else {
            $columns[] = Column::make('Driver', 'earning.user.name')->searchable();
        }

        $columns[] = Column::make('Paid By', 'user.name');
        $columns[] = Column::make('Paid On', 'created_at')->sortable()->format(fn ($value) => $value ? $value->format('d M Y') : '');

        return $columns;
    }
}
