import './bootstrap';

import Alpine from 'alpinejs';
import cartStore from './cart';

window.Alpine = Alpine;

Alpine.plugin(cartStore);
Alpine.start();
