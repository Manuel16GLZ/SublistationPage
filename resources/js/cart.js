/**
 * Carrito POS de Sublistation (Alpine store).
 * Se guarda en localStorage para que persista entre la landing y el catálogo.
 */
const STORAGE_KEY = 'sublistation.cart.v1';

const isAuthenticated = () =>
    document.querySelector('meta[name="user-authenticated"]')?.content === '1';

const load = () => {
    try {
        const data = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        return Array.isArray(data) ? data : [];
    } catch (e) {
        return [];
    }
};

export default (Alpine) => {
    Alpine.store('cart', {
        items: load(),
        open: false,
        toast: null,
        _timer: null,

        get count() {
            if (!isAuthenticated()) return 0;
            return this.items.reduce((n, i) => n + i.qty, 0);
        },
        get total() {
            return this.items.reduce((n, i) => n + i.qty * i.price, 0);
        },

        save() {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(this.items));
        },

        add(product, qty = 1) {
            if (!isAuthenticated()) {
                window.location.href = '/login';
                return false;
            }
            const found = this.items.find((i) => i.sku === product.sku);
            if (found) {
                found.qty = Math.min(found.qty + qty, 9999);
            } else {
                this.items.push({
                    sku: product.sku,
                    name: product.name,
                    price: Number(product.price),
                    unit: product.unit || 'pieza',
                    qty,
                });
            }
            this.save();
            this.notify(`${product.name} agregado al carrito`);
            return true;
        },

        setQty(sku, qty) {
            const item = this.items.find((i) => i.sku === sku);
            if (!item) return;
            item.qty = Math.max(1, Math.min(Number(qty) || 1, 9999));
            this.save();
        },

        remove(sku) {
            this.items = this.items.filter((i) => i.sku !== sku);
            this.save();
        },

        clear() {
            this.items = [];
            this.save();
        },

        notify(message) {
            this.toast = message;
            clearTimeout(this._timer);
            this._timer = setTimeout(() => (this.toast = null), 2600);
        },

        money(value) {
            return new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN',
                maximumFractionDigits: 0,
            }).format(value);
        },
    });
};
