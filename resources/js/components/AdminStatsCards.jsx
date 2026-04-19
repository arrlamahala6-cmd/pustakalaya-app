import React from 'react';

export default function AdminStatsCards() {
    const stats = window.dashboardStats || {};

    const cards = [
        {
            title: 'Total Buku',
            value: stats.total_buku || 0,
            icon: '📚',
            color: 'from-blue-500 to-blue-600',
            bg: 'bg-blue-50',
        },
        {
            title: 'Total User',
            value: stats.total_user || 0,
            icon: '👥',
            color: 'from-emerald-500 to-emerald-600',
            bg: 'bg-emerald-50',
        },
        {
            title: 'Total Transaksi',
            value: stats.total_transaksi || 0,
            icon: '📋',
            color: 'from-violet-500 to-violet-600',
            bg: 'bg-violet-50',
        },
        {
            title: 'Total Denda',
            value: `Rp ${(stats.total_denda || 0).toLocaleString('id-ID')}`,
            icon: '💰',
            color: 'from-amber-500 to-amber-600',
            bg: 'bg-amber-50',
        },
    ];

    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {cards.map((card, i) => (
                <div
                    key={i}
                    className="relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100"
                >
                    <div className={`absolute top-0 left-0 w-full h-1 bg-gradient-to-r ${card.color}`}></div>
                    <div className="p-6">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-500 uppercase tracking-wide">{card.title}</p>
                                <p className="text-3xl font-bold text-gray-800 mt-2">{card.value}</p>
                            </div>
                            <div className={`w-14 h-14 ${card.bg} rounded-2xl flex items-center justify-center text-2xl`}>
                                {card.icon}
                            </div>
                        </div>
                    </div>
                </div>
            ))}
        </div>
    );
}