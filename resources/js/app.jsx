import React from 'react';
import { createRoot } from 'react-dom/client';
import AdminDashboardCharts from './components/AdminDashboardCharts';
import AdminStatsCards from './components/AdminStatsCards';
import UserDashboard from './components/UserDashboard';

const chartEl = document.getElementById('admin-charts');
if (chartEl) {
    const root = createRoot(chartEl);
    root.render(<AdminDashboardCharts />);
}

const statsEl = document.getElementById('admin-stats');
if (statsEl) {
    const root = createRoot(statsEl);
    root.render(<AdminStatsCards />);
}

const userEl = document.getElementById('user-dashboard-react');
if (userEl) {
    const root = createRoot(userEl);
    root.render(<UserDashboard />);
}