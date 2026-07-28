import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import Sortable from 'sortablejs';

window.Alpine = Alpine;
window.Chart = Chart;
window.Sortable = Sortable;

// Shared chart palette that adapts to dark mode.
window.beznChartColors = ['#6366f1', '#ec4899', '#22c55e', '#f59e0b', '#3b82f6', '#a855f7', '#14b8a6', '#ef4444', '#eab308', '#64748b'];

Alpine.start();
