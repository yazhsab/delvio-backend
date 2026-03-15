<?php

namespace App\Livewire;

use App\Models\Vendor;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;

class DashboardLivewire extends Component
{
    public function render()
    {
        $totalOrders = $this->formatNumber(Order::mine()->count());
        $totalEarnings = $this->formatNumber(Order::mine()->sum('total'));
        $totalVendors = $this->formatNumber(Vendor::count());
        $totalClients = $this->formatNumber(User::client()->count());

        return view('livewire.dashboard', [
            'totalOrders' => $totalOrders,
            'totalEarnings' => $totalEarnings,
            'totalVendors' => $totalVendors,
            'totalClients' => $totalClients,
            'earningChart' => $this->earningChart(),
            'usersChart' => $this->usersChart(),
            'vendorsChart' => $this->vendorsChart(),
            'ordersChart' => $this->ordersChart(),
        ]);
    }

    public function earningChart(): array
    {
        $labels = [];
        $data = [];
        for ($i = 0; $i < 12; $i++) {
            $date = Carbon::now()->firstOfYear()->addMonths($i);
            $labels[] = $date->format('M');
            $data[] = round((float) Order::mine()->whereMonth('created_at', $date)->sum('total'), 2);
        }
        return ['title' => 'Total Earnings (' . date('Y') . ')', 'labels' => $labels, 'data' => $data];
    }

    public function usersChart(): array
    {
        $labels = [];
        $data = [];
        for ($i = 0; $i < 7; $i++) {
            $date = Carbon::now()->startOfWeek()->addDays($i);
            $labels[] = $date->format('D');
            $data[] = User::whereDate('created_at', $date)->count();
        }
        return ['title' => 'Users This Week', 'labels' => $labels, 'data' => $data];
    }

    public function vendorsChart(): array
    {
        $labels = [];
        $data = [];
        for ($i = 0; $i < 12; $i++) {
            $date = Carbon::now()->firstOfYear()->addMonths($i);
            $labels[] = $date->format('M');
            $data[] = Vendor::whereMonth('created_at', $date)->count();
        }
        return ['title' => 'Vendors This Year', 'labels' => $labels, 'data' => $data];
    }

    public function ordersChart(): array
    {
        $labels = [];
        $data = [];
        for ($i = 0; $i < 12; $i++) {
            $date = Carbon::now()->firstOfYear()->addMonths($i);
            $labels[] = $date->format('M');
            $data[] = Order::mine()->whereMonth('created_at', $date)->count();
        }
        return ['title' => 'Total Orders (' . date('Y') . ')', 'labels' => $labels, 'data' => $data];
    }

    /**
     * Format a number with K/M/B suffix (replaces nicmart/numbers package).
     */
    private function formatNumber($value): string
    {
        $value = (float) $value;
        if ($value >= 1000000000) {
            return round($value / 1000000000, 1) . 'B';
        }
        if ($value >= 1000000) {
            return round($value / 1000000, 1) . 'M';
        }
        if ($value >= 1000) {
            return round($value / 1000, 1) . 'K';
        }
        return (string) round($value);
    }
}
