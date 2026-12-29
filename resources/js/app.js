import { initNavbar } from './ui.js';
import { initHomePage } from './pages/home.js';
import { initLoginPage } from './pages/login.js';
import { initRegisterPage } from './pages/register.js';
import { initCreatorStudioPage } from './pages/creator-studio.js';
import { initCollectionPage } from './pages/collection.js';

document.addEventListener('DOMContentLoaded', async () => {
    const page = document.body.dataset.page || 'home';

    await initNavbar();

    switch (page) {
        case 'home':
            initHomePage();
            break;
        case 'login':
            initLoginPage();
            break;
        case 'register':
            initRegisterPage();
            break;
        case 'creator-studio':
            await initCreatorStudioPage();
            break;
        case 'collection':
            await initCollectionPage();
            break;
        default:
            break;
    }
});
