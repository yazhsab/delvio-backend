<?php

namespace App\Livewire\Tables;

use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Exception;

class WalletTransactionTable extends BaseTableComponent
{
    protected $model = WalletTransaction::class;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        return WalletTransaction::with('wallet.user', 'payment_method');
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable(),
            Column::make('Image')
                ->label(fn ($row, Column $column) => view('components.table.image_sm', ['model' => $row]))
                ->html(),
            Column::make('Transaction Code', 'session_id'),
            Column::make('Amount', 'amount')
                ->format(fn ($value, $row, Column $column) => view('components.table.price', ['model' => $row]))
                ->searchable()->sortable()->html(),
            Column::make('User', 'wallet.user.name')->searchable()->sortable(),
            Column::make('Status', 'status')->searchable()->sortable(),
            Column::make('Method')
                ->label(fn ($row, Column $column) => $row->payment_method?->name ?? ''),
            Column::make('Created At', 'created_at')->sortable()->format(fn ($value) => $value ? $value->format('d M Y') : ''),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.transaction_actions', ['model' => $row]))
                ->html(),
        ];
    }

    public function activateModel()
    {
        try {
            DB::beginTransaction();
            $this->selectedModel->status = "successful";
            $this->selectedModel->save();
            // update wallet balance
            $this->selectedModel->wallet->balance += $this->selectedModel->amount;
            $this->selectedModel->wallet->save();
            DB::commit();
            $this->showSuccessAlert("Activated");
        } catch (Exception $error) {
            DB::rollback();
            $this->showErrorAlert("Failed");
        }
    }

    public function deactivateModel()
    {
        try {
            DB::beginTransaction();
            $this->selectedModel->status = "failed";
            $this->selectedModel->save();
            DB::commit();
            $this->showSuccessAlert("Deactivated");
        } catch (Exception $error) {
            $this->showErrorAlert("Failed");
        }
    }
}
