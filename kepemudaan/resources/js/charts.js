import Chart from 'chart.js/auto';

/**
 * FR-19: Inisialisasi Chart.js dengan aturan ketat:
 * - Y-axis mulai dari 0 (beginAtZero: true)
 * - Tooltip memuat denominator & persentase
 * - Alternatif tabel untuk aksesibilitas (WCAG 2.2)
 * - Fetch asinkron dari endpoint /api/v1/dashboard/chart/{type}
 */
export async function initPortalChart(canvasId, chartType, endpointType) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    try {
        // Teruskan filter wilayah aktif (district_id / village_id) dari URL ke API grafik
        const currentParams = new URLSearchParams(window.location.search);
        const apiParams = new URLSearchParams();
        if (currentParams.get('district_id')) apiParams.set('district_id', currentParams.get('district_id'));
        if (currentParams.get('village_id')) apiParams.set('village_id', currentParams.get('village_id'));
        const qs = apiParams.toString() ? `?${apiParams.toString()}` : '';

        const response = await fetch(`/api/v1/dashboard/chart/${endpointType}${qs}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        if (!response.ok) return;
        const chartData = await response.json();

        // Render alternatif tabel teks untuk aksesibilitas
        const tableContainer = document.getElementById(`${canvasId}-table`);
        if (tableContainer && chartData.table_data) {
            renderTableAlternative(tableContainer, chartData);
        }

        const ctx = canvas.getContext('2d');
        new Chart(ctx, {
            type: chartType,
            data: {
                labels: chartData.labels,
                datasets: chartData.datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: (chartType === 'bar' || chartType === 'line') ? {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                } : {},
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) label += ': ';
                                const val = context.raw || 0;
                                label += val;
                                if (chartData.summary && chartData.summary.total) {
                                    const pct = Math.round((val / chartData.summary.total) * 100);
                                    label += ` (${pct}% dari total ${chartData.summary.total})`;
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });
    } catch (e) {
        console.error('Error rendering chart:', e);
    }
}

function renderTableAlternative(container, chartData) {
    if (!chartData.table_data || chartData.table_data.length === 0) return;

    const headers = Object.keys(chartData.table_data[0]);
    let html = '<table class="table-auto w-full text-left text-xs border border-gray-200 mt-2">';
    html += '<thead class="bg-gray-50 border-b"><tr>';
    headers.forEach(h => {
        html += `<th class="p-2 font-medium text-gray-700 capitalize">${h.replace(/_/g, ' ')}</th>`;
    });
    html += '</tr></thead><tbody>';
    chartData.table_data.forEach(row => {
        html += '<tr class="border-b">';
        headers.forEach(h => {
            html += `<td class="p-2 text-gray-600">${row[h]}</td>`;
        });
        html += '</tr>';
    });
    html += '</tbody></table>';
    container.innerHTML = html;
}

window.initPortalChart = initPortalChart;

