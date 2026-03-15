<?php

namespace App\Livewire\Tables;

use App\Models\Vendor;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Exception;

class VendorTable extends BaseTableComponent
{
    protected $model = Vendor::class;

    public function mount(): void
    {
        if (Auth::user()->hasRole('manager')) {
            $this->canManage = false;
        }
    }

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        return Vendor::mine();
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->searchable()->sortable(),
            Column::make('Logo')
                ->label(fn ($row, Column $column) => view('components.table.logo', ['model' => $row]))
                ->html(),
            Column::make('Name', 'name')->searchable()->sortable(),
            Column::make('Address', 'address')->searchable(),
            Column::make('Type')
                ->label(fn ($row, Column $column) => $row->type),
            Column::make('Active', 'is_active')
                ->format(fn ($value, $row, Column $column) => view('components.table.active', ['model' => $row]))
                ->html(),
            Column::make('Created At', 'created_at')->sortable()->format(fn ($value) => $value ? $value->format('d M Y') : ''),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.market_actions', ['model' => $row]))
                ->html(),
        ];
    }

    public function deleteModel()
    {
        try {
            $this->isDemo();
            DB::beginTransaction();
            $this->selectedModel->delete();
            DB::commit();
            $this->showSuccessAlert("Deleted");
        } catch (Exception $error) {
            DB::rollback();
            $this->showErrorAlert($error->getMessage() ?? "Failed");
        }
    }
}
