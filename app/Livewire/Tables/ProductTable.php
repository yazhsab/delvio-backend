<?php

namespace App\Livewire\Tables;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Exception;

class ProductTable extends BaseTableComponent
{
    protected $model = Product::class;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        $user = User::find(Auth::id());
        if ($user->hasRole('admin')) {
            return Product::query();
        } elseif ($user->hasRole('city-admin')) {
            return Product::with('vendor')->whereHas("vendor", function ($query) {
                return $query->where('creator_id', Auth::id());
            });
        } else {
            return Product::where("vendor_id", Auth::user()->vendor_id);
        }
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->searchable()->sortable(),
            Column::make('Image')
                ->label(fn ($row, Column $column) => view('components.table.image_sm', ['model' => $row]))
                ->html(),
            Column::make('Name', 'name')->searchable()->sortable(),
            Column::make('Price', 'price')
                ->format(fn ($value, $row, Column $column) => view('components.table.price', ['model' => $row]))
                ->searchable()->sortable()->html(),
            Column::make('Discount Price', 'discount_price')
                ->format(fn ($value, $row, Column $column) => view('components.table.discount_price', ['model' => $row]))
                ->searchable()->sortable()->html(),
            Column::make('Available Qty', 'available_qty')->sortable(),
            Column::make('Active', 'is_active')
                ->format(fn ($value, $row, Column $column) => view('components.table.active', ['model' => $row]))
                ->html(),
            Column::make('Created At', 'created_at')->sortable()->format(fn ($value) => $value ? $value->format('d M Y') : ''),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.product_actions', ['model' => $row]))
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
