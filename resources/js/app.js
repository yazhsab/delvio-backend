// Alpine.js is NOT imported here — Livewire 3 bundles its own Alpine
// with the $wire plugin that powers @entangle and other Livewire-Alpine integrations.
// Importing Alpine separately causes "Detected multiple instances of Alpine running".

import ApexCharts from 'apexcharts';
import Swal from 'sweetalert2';
import '@fortawesome/fontawesome-free/js/all.js';

import $ from 'jquery';
window.$ = window.jQuery = $;
import select2 from 'select2';
select2($);

window.ApexCharts = ApexCharts;
window.Swal = Swal;
