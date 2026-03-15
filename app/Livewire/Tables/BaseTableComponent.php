<?php

namespace App\Livewire\Tables;

use Exception;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Support\Facades\App;
use Illuminate\Database\Eloquent\Builder;

abstract class BaseTableComponent extends DataTableComponent
{
    public $canManage = true;
    public $selectedModel;

    protected $listeners = [
        'activateModel',
        'deactivateModel',
        'deleteModel',
        'refreshTable' => '$refresh',
    ];

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('id', 'desc')
            ->setPerPageAccepted([10, 20, 25, 40, 50, 100])
            ->setTableAttributes(['class' => 'w-full table bg-gray-100 rounded shadow overflow-hidden'])
            ->setTheadAttributes(['class' => 'bg-gray-300 text-left'])
            ->setTdAttributes(function (Column $column, $row, $columnIndex, $rowIndex) {
                return ['class' => 'p-2'];
            })
            ->setThAttributes(function (Column $column) {
                return ['class' => 'p-2'];
            });
    }

    // Alert
    public function showSuccessAlert($message = "")
    {
        $this->alert('success', "", [
            'position' => 'center',
            'text' => $message,
            'toast' => false,
        ]);
    }

    public function showWarningAlert($message = "")
    {
        $this->alert('warning', "", [
            'position' => 'center',
            'text' => $message,
            'toast' => false,
        ]);
    }

    public function showErrorAlert($message = "")
    {
        $this->alert('error', "", [
            'position' => 'center',
            'text' => $message,
            'toast' => false,
        ]);
    }

    // Activate/Deactivate/Delete
    public function initiateActivate($id)
    {
        $this->selectedModel = $this->model::find($id);
        $this->confirm('Activate', [
            'toast' => false,
            'text' => 'Are you sure you want to activate the selected data?',
            'position' => 'center',
            'showConfirmButton' => true,
            'cancelButtonText' => "Cancel",
            'onConfirmed' => 'activateModel',
            'onCancelled' => 'cancelled'
        ]);
    }

    public function initiateDeactivate($id)
    {
        $this->selectedModel = $this->model::find($id);
        $this->confirm('Deactivate', [
            'toast' => false,
            'text' => 'Are you sure you want to deactivate the selected data?',
            'position' => 'center',
            'showConfirmButton' => true,
            'cancelButtonText' => "Cancel",
            'onConfirmed' => 'deactivateModel',
            'onCancelled' => 'cancelled'
        ]);
    }

    public function initiateDelete($id)
    {
        $this->selectedModel = $this->model::find($id);
        $this->confirm('Delete', [
            'toast' => false,
            'text' => 'Are you sure you want to delete the selected data?',
            'position' => 'center',
            'showConfirmButton' => true,
            'cancelButtonText' => "Cancel",
            'onConfirmed' => 'deleteModel',
            'onCancelled' => 'cancelled'
        ]);
    }

    public function activateModel()
    {
        try {
            $this->selectedModel->is_active = true;
            $this->selectedModel->save();
            $this->showSuccessAlert("Activated");
        } catch (Exception $error) {
            $this->showErrorAlert("Failed");
        }
    }

    public function deactivateModel()
    {
        try {
            $this->selectedModel->is_active = false;
            $this->selectedModel->save();
            $this->showSuccessAlert("Deactivated");
        } catch (Exception $error) {
            $this->showErrorAlert("Failed");
        }
    }

    public function deleteModel()
    {
        try {
            $this->isDemo();
            $this->selectedModel->delete();
            $this->showSuccessAlert("Deleted");
        } catch (Exception $error) {
            $this->showErrorAlert($error->getMessage() ?? "Failed");
        }
    }

    public function isDemo()
    {
        if (!App::environment('production')) {
            throw new Exception("App is in demo version. Some changes can't be made");
        }
    }
}
