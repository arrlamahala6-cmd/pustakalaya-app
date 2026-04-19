import React, { useEffect, useRef } from 'react';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

export default function AdminDashboardCharts() {
    const barRef = useRef(null);
    const doughnutRef = useRef(null);
    const barChart = useRef(null);
    const doughnutChart = useRef(null);

    useEffect(() => {
        const chartData = window.chartData || [];
        const stats = window.dashboardStats || {};

        if (barRef.current) {
            if (barChart.current) barChart.current.destroy();
            const ctx = barRef.current.getContext('2d');
            barChart.current = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chartData.map(d => d.bulan),
                    datasets: [{
                        label: 'Transaksi per Bulan',
                        data: chartData.map(d => d.total),
                        backgroundColor: 'rgba(99, 102, 241, 0.8)',
                        borderColor: 'rgba(99, 102, 241, 1)',
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                font: { size: 13, weight: '500' },
                                usePointStyle: true,
                                padding: 20,
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, font: { size: 12 } },
                            grid: { color: 'rgba(0,0,0,0.05)' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 12 } }
                        }
                    }
                }
            });
        }

        if (doughnutRef.current) {
            if (doughnutChart.current) doughnutChart.current.destroy();
            const ctx2 = doughnutRef.current.getContext('2d');
            doughnutChart.current = new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: ['Dipinjam', 'Dikembalikan'],
                    datasets: [{
                        data: [stats.buku_dipinjam || 0, stats.buku_dikembalikan || 0],
                        backgroundColor: ['rgba(245, 158, 11, 0.85)', 'rgba(16, 185, 129, 0.85)'],
                        borderColor: ['rgba(245, 158, 11, 1)', 'rgba(16, 185, 129, 1)'],
                        borderWidth: 2,
                        hoverOffset: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: { size: 13, weight: '500' },
                                usePointStyle: true,
                                padding: 20,
                            }
                        }
                    }
                }
            });
        }

        return () => {
            if (barChart.current) barChart.current.destroy();
            if (doughnutChart.current) doughnutChart.current.destroy();
        };
    }, []);

    return (
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div className="lg:col-span-2 bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                <h3 className="text-lg font-bold text-gray-800 mb-4">📊 Transaksi per Bulan</h3>
                <div style={{ height: '300px' }}>
                    <canvas ref={barRef}></canvas>
                </div>
            </div>
            <div className="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                <h3 className="text-lg font-bold text-gray-800 mb-4">📈 Status Peminjaman</h3>
                <div style={{ height: '300px' }}>
                    <canvas ref={doughnutRef}></canvas>
                </div>
            </div>
        </div>
    );
}