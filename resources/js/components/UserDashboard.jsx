import React, { useState } from 'react';

export default function UserDashboard() {
    const books       = window.userBooks       || [];
    const activeLoans = window.userActiveLoans || [];
    const history     = window.userHistory     || [];
    const stats       = window.userStats       || {};
    const profile     = window.userProfile     || {};
    const csrfToken   = document.querySelector('meta[name="csrf-token"]')?.content;

    const [activeTab, setActiveTab] = useState('books');
    const [search, setSearch]       = useState('');

    const filteredBooks = books.filter(b =>
        b.judul.toLowerCase().includes(search.toLowerCase()) ||
        b.penulis.toLowerCase().includes(search.toLowerCase())
    );

    const formatCurrency = (val) =>
        new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(val);

    const formatDate = (dateStr) => {
        if (!dateStr) return '-';
        return new Date(dateStr).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    };

    const getDaysRemaining = (tanggalPinjam) => {
        const pinjam    = new Date(tanggalPinjam);
        const now       = new Date();
        const diffDays  = Math.floor((now - pinjam) / (1000 * 60 * 60 * 24));
        const remaining = 7 - diffDays;
        return { diffDays, remaining };
    };

    const tabs = [
        { key: 'books',   label: '📚 Daftar Buku',      count: books.length },
        { key: 'active',  label: '📖 Sedang Dipinjam',   count: activeLoans.length },
        { key: 'history', label: '📋 Riwayat',           count: history.length },
        { key: 'fines',   label: '💰 Denda',             count: history.filter(h => h.denda > 0).length },
        { key: 'profile', label: '👤 Profil',            count: null },
    ];

    return (
        <div>
            {/* ===== STATS ===== */}
            <div className="grid grid-cols-1 sm:grid-cols-4 gap-6 mb-8">
                {[
                    { label: 'Total Pinjam',     value: stats.total_pinjam || 0,              color: 'blue',  icon: '📚' },
                    { label: 'Sedang Dipinjam',  value: stats.sedang_dipinjam || 0,           color: 'amber', icon: '📖' },
                    { label: 'Total Denda',      value: formatCurrency(stats.total_denda||0), color: 'red',   icon: '💰' },
                    { label: 'Dikembalikan',     value: history.filter(h => h.status === 'dikembalikan').length, color: 'green', icon: '✅' },
                ].map((s, i) => (
                    <div key={i} className="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 relative overflow-hidden">
                        <div className={`absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-${s.color}-500 to-${s.color}-600`}></div>
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm text-gray-500 font-medium">{s.label}</p>
                                <p className="text-3xl font-bold text-gray-800">{s.value}</p>
                            </div>
                            <div className={`w-12 h-12 bg-${s.color}-50 rounded-xl flex items-center justify-center text-xl`}>{s.icon}</div>
                        </div>
                    </div>
                ))}
            </div>

            {/* ===== TABS ===== */}
            <div className="flex flex-wrap gap-2 mb-6">
                {tabs.map(tab => (
                    <button
                        key={tab.key}
                        onClick={() => setActiveTab(tab.key)}
                        className={`px-5 py-2.5 rounded-xl font-medium text-sm transition-all duration-200 ${
                            activeTab === tab.key
                                ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200'
                                : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200'
                        }`}
                    >
                        {tab.label} {tab.count !== null && <span className="ml-1 opacity-75">({tab.count})</span>}
                    </button>
                ))}
            </div>

            {/* ===== DAFTAR BUKU ===== */}
            {activeTab === 'books' && (
                <div>
                    <div className="mb-6">
                        <input
                            type="text"
                            placeholder="🔍 Cari buku berdasarkan judul atau penulis..."
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            className="w-full sm:w-96 px-5 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all bg-white shadow-sm"
                        />
                    </div>
                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        {filteredBooks.map(book => (
                            <div key={book.id} className="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                                <div className="h-2 bg-gradient-to-r from-indigo-500 to-purple-500"></div>
                                <div className="p-6">
                                    <h3 className="font-bold text-lg text-gray-800 mb-2 line-clamp-2">{book.judul}</h3>
                                    <div className="space-y-1 mb-4">
                                        <p className="text-sm text-gray-500">✍️ {book.penulis}</p>
                                        <p className="text-sm text-gray-500">🏢 {book.penerbit}</p>
                                        <p className="text-sm text-gray-500">📅 {book.tahun}</p>
                                    </div>
                                    <div className="flex items-center justify-between">
                                        <span className={`text-sm font-semibold px-3 py-1 rounded-full ${book.stok > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}`}>
                                            Stok: {book.stok}
                                        </span>
                                        {book.stok > 0 ? (
                                            <form method="POST" action={`/user/borrow/${book.id}`}>
                                                <input type="hidden" name="_token" value={csrfToken} />
                                                <button type="submit" className="px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-700 transition-colors shadow-md">
                                                    📖 Pinjam
                                                </button>
                                            </form>
                                        ) : (
                                            <span className="px-4 py-2 bg-gray-100 text-gray-400 rounded-xl text-sm font-medium">Habis</span>
                                        )}
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>
                    {filteredBooks.length === 0 && (
                        <div className="text-center py-12 text-gray-400">
                            <p className="text-4xl mb-3">📭</p>
                            <p>Tidak ada buku ditemukan.</p>
                        </div>
                    )}
                </div>
            )}

            {/* ===== SEDANG DIPINJAM ===== */}
            {activeTab === 'active' && (
                <div className="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    {activeLoans.length > 0 ? (
                        <div className="overflow-x-auto">
                            <table className="w-full">
                                <thead className="bg-gray-50">
                                    <tr>
                                        <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Buku</th>
                                        <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                                        <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Batas Kembali</th>
                                        <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                        <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-gray-100">
                                    {activeLoans.map(loan => {
                                        const { remaining } = getDaysRemaining(loan.tanggal_pinjam);
                                        const isLate = remaining < 0;
                                        const estimatedFine = isLate ? Math.abs(remaining) * 1000 : 0;
                                        const batasKembali = new Date(new Date(loan.tanggal_pinjam).getTime() + 7 * 24 * 60 * 60 * 1000);

                                        return (
                                            <tr key={loan.id} className="hover:bg-gray-50 transition-colors">
                                                <td className="px-6 py-4">
                                                    <p className="font-medium text-gray-800">{loan.book?.judul}</p>
                                                    <p className="text-xs text-gray-400">{loan.book?.penulis}</p>
                                                </td>
                                                <td className="px-6 py-4 text-gray-600 text-sm">{formatDate(loan.tanggal_pinjam)}</td>
                                                <td className="px-6 py-4 text-sm">
                                                    <p className={isLate ? 'text-red-600 font-semibold' : 'text-gray-600'}>{formatDate(batasKembali)}</p>
                                                    {isLate
                                                        ? <p className="text-xs text-red-500 mt-1">⚠️ Terlambat {Math.abs(remaining)} hari (est. denda: {formatCurrency(estimatedFine)})</p>
                                                        : <p className="text-xs text-green-600 mt-1">✅ Sisa {remaining} hari</p>
                                                    }
                                                </td>
                                                <td className="px-6 py-4">
                                                    <span className={`px-3 py-1 rounded-full text-xs font-semibold ${isLate ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700'}`}>
                                                        {isLate ? 'Terlambat' : 'Dipinjam'}
                                                    </span>
                                                </td>
                                                <td className="px-6 py-4">
                                                    <form method="POST" action={`/user/return/${loan.id}`}>
                                                        <input type="hidden" name="_token" value={csrfToken} />
                                                        <input type="hidden" name="_method" value="PUT" />
                                                        <button type="submit" className="px-4 py-2 bg-green-600 text-white rounded-xl text-sm font-medium hover:bg-green-700 transition-colors">
                                                            ✅ Kembalikan
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        );
                                    })}
                                </tbody>
                            </table>
                        </div>
                    ) : (
                        <div className="text-center py-12 text-gray-400">
                            <p className="text-4xl mb-3">✨</p>
                            <p>Tidak ada buku yang sedang dipinjam.</p>
                        </div>
                    )}
                </div>
            )}

            {/* ===== RIWAYAT ===== */}
            {activeTab === 'history' && (
                <div className="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    {history.length > 0 ? (
                        <div className="overflow-x-auto">
                            <table className="w-full">
                                <thead className="bg-gray-50">
                                    <tr>
                                        <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Buku</th>
                                        <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                                        <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Kembali</th>
                                        <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Durasi</th>
                                        <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                        <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Denda</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-gray-100">
                                    {history.map(h => {
                                        let durasi = '-';
                                        if (h.tanggal_pinjam && h.tanggal_kembali) {
                                            const d1 = new Date(h.tanggal_pinjam);
                                            const d2 = new Date(h.tanggal_kembali);
                                            durasi = Math.floor((d2 - d1) / (1000 * 60 * 60 * 24)) + ' hari';
                                        }
                                        return (
                                            <tr key={h.id} className="hover:bg-gray-50 transition-colors">
                                                <td className="px-6 py-4">
                                                    <p className="font-medium text-gray-800">{h.book?.judul}</p>
                                                    <p className="text-xs text-gray-400">{h.book?.penulis}</p>
                                                </td>
                                                <td className="px-6 py-4 text-gray-600 text-sm">{formatDate(h.tanggal_pinjam)}</td>
                                                <td className="px-6 py-4 text-gray-600 text-sm">{h.tanggal_kembali ? formatDate(h.tanggal_kembali) : '-'}</td>
                                                <td className="px-6 py-4 text-gray-600 text-sm">{durasi}</td>
                                                <td className="px-6 py-4">
                                                    <span className={`px-3 py-1 rounded-full text-xs font-semibold ${h.status === 'dipinjam' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700'}`}>
                                                        {h.status === 'dipinjam' ? 'Dipinjam' : 'Dikembalikan'}
                                                    </span>
                                                </td>
                                                <td className="px-6 py-4">
                                                    {h.denda > 0
                                                        ? <span className="text-red-600 font-semibold">{formatCurrency(h.denda)}</span>
                                                        : <span className="text-gray-400">-</span>
                                                    }
                                                </td>
                                            </tr>
                                        );
                                    })}
                                </tbody>
                            </table>
                        </div>
                    ) : (
                        <div className="text-center py-12 text-gray-400">
                            <p className="text-4xl mb-3">📭</p>
                            <p>Belum ada riwayat transaksi.</p>
                        </div>
                    )}
                </div>
            )}

            {/* ===== DENDA ===== */}
            {activeTab === 'fines' && (
                <div>
                    <div className="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
                        <div className="flex items-center justify-between">
                            <div>
                                <h3 className="text-lg font-bold text-gray-800">💰 Ringkasan Denda</h3>
                                <p className="text-sm text-gray-500 mt-1">Denda Rp 1.000/hari setelah melewati batas 7 hari peminjaman</p>
                            </div>
                            <div className="text-right">
                                <p className="text-sm text-gray-500">Total Denda</p>
                                <p className="text-3xl font-bold text-red-600">{formatCurrency(stats.total_denda || 0)}</p>
                            </div>
                        </div>
                    </div>
                    <div className="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                        {history.filter(h => h.denda > 0).length > 0 ? (
                            <div className="overflow-x-auto">
                                <table className="w-full">
                                    <thead className="bg-gray-50">
                                        <tr>
                                            <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Buku</th>
                                            <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                                            <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Kembali</th>
                                            <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Keterlambatan</th>
                                            <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Denda</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-gray-100">
                                        {history.filter(h => h.denda > 0).map(h => {
                                            let lateDays = 0;
                                            if (h.tanggal_pinjam && h.tanggal_kembali) {
                                                const totalDays = Math.floor((new Date(h.tanggal_kembali) - new Date(h.tanggal_pinjam)) / (1000 * 60 * 60 * 24));
                                                lateDays = totalDays > 7 ? totalDays - 7 : 0;
                                            }
                                            return (
                                                <tr key={h.id} className="hover:bg-gray-50 transition-colors">
                                                    <td className="px-6 py-4 font-medium text-gray-800">{h.book?.judul}</td>
                                                    <td className="px-6 py-4 text-gray-600 text-sm">{formatDate(h.tanggal_pinjam)}</td>
                                                    <td className="px-6 py-4 text-gray-600 text-sm">{formatDate(h.tanggal_kembali)}</td>
                                                    <td className="px-6 py-4">
                                                        <span className="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">{lateDays} hari</span>
                                                    </td>
                                                    <td className="px-6 py-4 text-red-600 font-bold">{formatCurrency(h.denda)}</td>
                                                </tr>
                                            );
                                        })}
                                    </tbody>
                                </table>
                            </div>
                        ) : (
                            <div className="text-center py-12 text-gray-400">
                                <p className="text-4xl mb-3">🎉</p>
                                <p>Tidak ada denda. Terima kasih sudah mengembalikan tepat waktu!</p>
                            </div>
                        )}
                    </div>
                </div>
            )}

            {/* ===== PROFIL ===== */}
            {activeTab === 'profile' && (
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div className="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                        <h3 className="text-lg font-bold text-gray-800 mb-6">👤 Informasi Profil</h3>
                        <div className="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                            <div className="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 font-bold text-2xl">
                                {profile.name ? profile.name.charAt(0).toUpperCase() : 'U'}
                            </div>
                            <div>
                                <p className="text-xl font-bold text-gray-800">{profile.name}</p>
                                <p className="text-sm text-gray-500">{profile.email}</p>
                                <span className="inline-block mt-1 px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold capitalize">{profile.role}</span>
                            </div>
                        </div>
                        <div className="space-y-4">
                            {[
                                { label: 'Bergabung sejak',    value: profile.created_at },
                                { label: 'Total peminjaman',   value: `${stats.total_pinjam || 0} buku` },
                                { label: 'Sedang dipinjam',    value: `${stats.sedang_dipinjam || 0} buku` },
                                { label: 'Total denda',        value: formatCurrency(stats.total_denda || 0), red: (stats.total_denda || 0) > 0 },
                            ].map((item, i) => (
                                <div key={i} className="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                                    <span className="text-sm text-gray-500">{item.label}</span>
                                    <span className={`text-sm font-semibold ${item.red ? 'text-red-600' : 'text-gray-800'}`}>{item.value}</span>
                                </div>
                            ))}
                        </div>
                    </div>

                    <div className="space-y-6">
                        {/* Edit Profil */}
                        <div className="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                            <h3 className="text-lg font-bold text-gray-800 mb-6">✏️ Edit Profil</h3>
                            <form method="POST" action="/user/profile">
                                <input type="hidden" name="_token" value={csrfToken} />
                                <input type="hidden" name="_method" value="PUT" />
                                <div className="space-y-4">
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                                        <input type="text" name="name" defaultValue={profile.name}
                                            className="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required />
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                        <input type="email" name="email" defaultValue={profile.email}
                                            className="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required />
                                    </div>
                                    <button type="submit" className="w-full py-3 bg-indigo-600 text-white rounded-xl font-medium hover:bg-indigo-700 transition-colors shadow-md">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>

                        {/* Ubah Password */}
                        <div className="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                            <h3 className="text-lg font-bold text-gray-800 mb-6">🔒 Ubah Password</h3>
                            <form method="POST" action="/user/password">
                                <input type="hidden" name="_token" value={csrfToken} />
                                <input type="hidden" name="_method" value="PUT" />
                                <div className="space-y-4">
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2">Password Lama</label>
                                        <input type="password" name="current_password"
                                            className="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required minLength={6} />
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                                        <input type="password" name="password"
                                            className="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required minLength={6} />
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                                        <input type="password" name="password_confirmation"
                                            className="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required minLength={6} />
                                    </div>
                                    <button type="submit" className="w-full py-3 bg-slate-800 text-white rounded-xl font-medium hover:bg-slate-900 transition-colors shadow-md">
                                        Ubah Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}