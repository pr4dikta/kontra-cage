import Alpine from 'alpinejs';
import {
    createIcons,
    Menu,
    X,
    ChevronRight,
    ChevronLeft,
    ArrowUpRight,
} from 'lucide';

window.Alpine = Alpine;
Alpine.start();

createIcons({
    icons: {
        Menu,
        X,
        ChevronRight,
        ChevronLeft,
        ArrowUpRight,
    },
});
