@section('title', 'Dashboard')
    <div>
        <x-baseview title="Dashboard">

            {{-- Info cards --}}
            <div class="grid gap-6 mt-10 md:grid-cols-2 lg:grid-cols-4">

                {{-- Orders --}}
                <x-dashboard-card bg="bg-primary-100" title="TOTAL ORDERS" value="{{ $totalOrders }}">
                    <x-heroicon-s-shopping-bag class="w-16 text-primary-600" />
                </x-dashboard-card>

                {{-- Earning --}}
                <x-dashboard-card bg="bg-blue-100" title="TOTAL EARNINGS" value="{{ setting('currency') }} {{ $totalEarnings }}">
                    <x-heroicon-s-banknotes class="w-16 text-primary-600" />
                </x-dashboard-card>
                @role('admin')
                {{-- Total Vendors --}}
                <x-dashboard-card bg="bg-red-100" title="TOTAL VENDORS" value="{{ $totalVendors }}">
                    <x-heroicon-s-cake class="w-16 text-primary-600" />
                </x-dashboard-card>

                {{-- Users --}}
                <x-dashboard-card bg="bg-yellow-100" title="TOTAL Clients" value="{{ $totalClients }}">
                    <x-heroicon-s-users class="w-16 text-primary-600" />
                </x-dashboard-card>
                @endrole
            </div>

            {{-- Charts --}}
            <div class="grid gap-6 mt-10 mb-20 lg:grid-cols-2">

                {{-- Earnings Chart --}}
                <x-dashboard-chart>
                    <div x-data="{
                        init() {
                            const chart = new ApexCharts(this.$refs.chart, {
                                chart: { type: 'area', height: 260, toolbar: { show: false } },
                                series: [{ name: 'Earnings', data: {{ json_encode($earningChart['data']) }} }],
                                xaxis: { categories: {{ json_encode($earningChart['labels']) }} },
                                title: { text: '{{ $earningChart['title'] }}', align: 'left' },
                                colors: ['#21a179'],
                                stroke: { curve: 'smooth', width: 2 },
                                fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.1 } },
                                dataLabels: { enabled: false },
                            });
                            chart.render();
                        }
                    }">
                        <div x-ref="chart"></div>
                    </div>
                </x-dashboard-chart>

                @role('admin')
                {{-- Users Chart --}}
                <x-dashboard-chart>
                    <div x-data="{
                        init() {
                            const chart = new ApexCharts(this.$refs.chart, {
                                chart: { type: 'bar', height: 260, toolbar: { show: false } },
                                series: [{ name: 'Users', data: {{ json_encode($usersChart['data']) }} }],
                                xaxis: { categories: {{ json_encode($usersChart['labels']) }} },
                                title: { text: '{{ $usersChart['title'] }}', align: 'left' },
                                colors: ['#3b82f6'],
                                dataLabels: { enabled: false },
                            });
                            chart.render();
                        }
                    }">
                        <div x-ref="chart"></div>
                    </div>
                </x-dashboard-chart>

                {{-- Vendors Chart --}}
                <x-dashboard-chart>
                    <div x-data="{
                        init() {
                            const chart = new ApexCharts(this.$refs.chart, {
                                chart: { type: 'area', height: 260, toolbar: { show: false } },
                                series: [{ name: 'Vendors', data: {{ json_encode($vendorsChart['data']) }} }],
                                xaxis: { categories: {{ json_encode($vendorsChart['labels']) }} },
                                title: { text: '{{ $vendorsChart['title'] }}', align: 'left' },
                                colors: ['#ef4444'],
                                stroke: { curve: 'smooth', width: 2 },
                                fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.1 } },
                                dataLabels: { enabled: false },
                            });
                            chart.render();
                        }
                    }">
                        <div x-ref="chart"></div>
                    </div>
                </x-dashboard-chart>
                @endrole

                {{-- Orders Chart --}}
                <x-dashboard-chart>
                    <div x-data="{
                        init() {
                            const chart = new ApexCharts(this.$refs.chart, {
                                chart: { type: 'area', height: 260, toolbar: { show: false } },
                                series: [{ name: 'Orders', data: {{ json_encode($ordersChart['data']) }} }],
                                xaxis: { categories: {{ json_encode($ordersChart['labels']) }} },
                                title: { text: '{{ $ordersChart['title'] }}', align: 'left' },
                                colors: ['#f59e0b'],
                                stroke: { curve: 'smooth', width: 2 },
                                fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.1 } },
                                dataLabels: { enabled: false },
                            });
                            chart.render();
                        }
                    }">
                        <div x-ref="chart"></div>
                    </div>
                </x-dashboard-chart>

            </div>

        </x-baseview>
    </div>
