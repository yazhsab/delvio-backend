<?php

namespace App\Livewire\Tables;

use App\Models\Currency;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Exception;

class CurrencyTable extends BaseTableComponent
{
    protected $model = Currency::class;

    public function configure(): void
    {
        parent::configure();
    }

    public function builder(): Builder
    {
        return Currency::query();
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->searchable()->sortable(),
            Column::make('Name', 'name')->searchable(),
            Column::make('Code', 'code')->searchable(),
            Column::make('Country Code', 'country_code')->searchable(),
            Column::make('Symbol', 'symbol')->searchable(),
            Column::make('Actions')
                ->label(fn ($row, Column $column) => view('components.buttons.currency_actions', ['model' => $row]))
                ->html(),
        ];
    }

    public function activateModel()
    {
        try {
            // update the site currency settings
            setting([
                'currencyCode' => $this->selectedModel->code,
                'currency' => $this->selectedModel->symbol,
                'currencyCountryCode' => $this->selectedModel->country_code ?? 'GH',
            ])->save();
            $this->showSuccessAlert("Activated");
        } catch (Exception $error) {
            $this->showErrorAlert("Failed");
        }
    }
}
