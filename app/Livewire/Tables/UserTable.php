<?php

namespace App\Livewire\Tables;

use App\Models\DeliveryAddress;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Exception;

class UserTable extends BaseTableComponent
{
    protected $model = User::class;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        $user = User::find(Auth::id());
        if ($user->hasRole('admin')) {
            return User::query();
        } else {
            return User::where('creator_id', Auth::id());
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
            Column::make('Email', 'email')->searchable()->sortable(),
            Column::make('Phone', 'phone')->searchable()->sortable(),
            Column::make('Wallet')
                ->label(fn ($row, Column $column) => view('components.table.wallet', ['model' => $row]))
                ->html(),
            Column::make('Commission(%)', 'commission'),
            Column::make('Role')
                ->label(fn ($row, Column $column) => $row->role_name),
            Column::make('Created At', 'created_at')->sortable()->format(fn ($value) => $value ? $value->format('d M Y') : ''),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.actions', ['model' => $row]))
                ->html(),
        ];
    }

    public function deleteModel()
    {
        try {
            $this->isDemo();
            DB::beginTransaction();
            $walletIds = Wallet::where('user_id', $this->selectedModel->id)->get()->pluck('id');
            DeliveryAddress::whereIn('user_id', [$this->selectedModel->id])->delete();
            WalletTransaction::whereIn('wallet_id', $walletIds)->delete();
            Wallet::whereIn('id', $walletIds)->delete();
            $this->selectedModel = $this->selectedModel->fresh();
            $this->selectedModel->delete();
            DB::commit();
            $this->showSuccessAlert("Deleted");
        } catch (Exception $error) {
            DB::rollback();
            $this->showErrorAlert($error->getMessage() ?? "Failed");
        }
    }
}
