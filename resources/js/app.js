import '@fontsource/lato/400.css';
import '@fontsource/lato/700.css';
import '@fontsource/libre-baskerville/400.css';
import '@fontsource/libre-baskerville/700.css';
import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';
import DashboardLayout from './Layouts/DashboardLayout.vue';
import PublicLayout from './Layouts/PublicLayout.vue';

const pages = import.meta.glob('./Pages/*.vue');
const dashboard = ['Account', 'Bookings', 'TraderDashboard', 'Orders', 'AdminDashboard', 'Approvals', 'AdminBookings', 'AdminEnquiries', 'AdminSubscribers', 'AdminSettings', 'ManageIndex', 'ManageForm'];

createInertiaApp({
    title: (title) => (title ? `${title} | Rosebank Sunday Market` : 'Rosebank Sunday Market'),
    resolve: async (name) => {
        const page = (await pages[`./Pages/${name}.vue`]()).default;
        page.layout ??= dashboard.includes(name) ? DashboardLayout : PublicLayout;
        return page;
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) }).use(plugin).mount(el);
        document.getElementById('boot')?.remove();
    },
    progress: { color: '#f2c85f', delay: 100 },
});

// If the first load fails, say so instead of spinning for ever.
setTimeout(() => {
    const text = document.querySelector('#boot span');
    if (text) text.textContent = 'Still loading. Your network seems slow; you can refresh to try again.';
}, 8000);
