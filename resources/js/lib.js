import { usePage } from '@inertiajs/vue3';
import { computed, reactive, watch } from 'vue';

export const money = (cents) => 'R' + (Number(cents || 0) / 100).toLocaleString('en-US', { minimumFractionDigits: cents % 100 ? 2 : 0, maximumFractionDigits: 2 }).replace(/,/g, ' ');

// Dates arrive as "2026-12-06" or "2026-12-06T11:00" in Johannesburg time.
const parse = (value) => new Date(value.length === 10 ? value + 'T00:00' : value);
export const date = (value, options = { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' }) => (value ? parse(value).toLocaleDateString('en-ZA', options) : '');
export const time = (value) => (value && !value.endsWith('T00:00') ? value.slice(11, 16) : '');
export const label = (value) => String(value ?? '').replace(/_/g, ' ').replace(/^./, (c) => c.toUpperCase());

export const useSite = () => computed(() => usePage().props.site ?? {});
export const useUser = () => computed(() => usePage().props.auth?.user ?? null);
export const homeFor = (user) => (!user ? '/login' : user.role === 'trader' ? '/trader' : user.role === 'customer' ? '/account' : '/admin');

// ---- Basket, saved in the visitor's browser
const KEY = 'rsm-basket';
const load = () => {
    try {
        const saved = JSON.parse(localStorage.getItem(KEY));
        return saved && typeof saved === 'object' ? saved : {};
    } catch {
        return {};
    }
};
export const basket = reactive({ items: load(), notice: '' });
watch(() => basket.items, (items) => {
    try {
        localStorage.setItem(KEY, JSON.stringify(items));
    } catch {
        /* private browsing: the basket lasts for this visit only */
    }
}, { deep: true });

export const basketCount = computed(() => Object.values(basket.items).reduce((sum, n) => sum + n, 0));
let timer;
export const addToBasket = (product) => {
    const next = (basket.items[product.id] || 0) + 1;
    basket.notice = next > product.stock ? `Only ${product.stock} available` : `${product.name} added to your basket`;
    if (next <= product.stock) basket.items[product.id] = Math.min(next, 99);
    clearTimeout(timer);
    timer = setTimeout(() => (basket.notice = ''), 3000);
};
