import { createRouter, createWebHistory } from 'vue-router';
import { authService } from '../api/auth';

// Importar componentes
import Login from '../views/Login.vue';
import Dashboard from '../views/Dashboard.vue';

// Usuarios
import UsersIndex from '../views/Users/Index.vue';
import UsersForm from '../views/Users/Form.vue';

// Roles
import RolesIndex from '../views/Roles/Index.vue';
import RolesForm from '../views/Roles/Form.vue';

// Programas
import ProgramsIndex from '../views/Programs/Index.vue';
import ProgramsForm from '../views/Programs/Form.vue';

const routes = [
    {
        path: '/',
        redirect: '/dashboard'
    },
    {
        path: '/login',
        name: 'Login',
        component: Login,
        meta: { requiresAuth: false }
    },
    {
        path: '/dashboard',
        name: 'Dashboard',
        component: Dashboard,
        meta: { requiresAuth: true }
    },
    // Rutas de Usuarios
    {
        path: '/usuarios',
        name: 'UsersIndex',
        component: UsersIndex,
        meta: { requiresAuth: true }
    },
    {
        path: '/usuarios/crear',
        name: 'UsersCreate',
        component: UsersForm,
        meta: { requiresAuth: true }
    },
    {
        path: '/usuarios/:id/editar',
        name: 'UsersEdit',
        component: UsersForm,
        meta: { requiresAuth: true }
    },
    // Rutas de Roles
    {
        path: '/roles',
        name: 'RolesIndex',
        component: RolesIndex,
        meta: { requiresAuth: true }
    },
    {
        path: '/roles/crear',
        name: 'RolesCreate',
        component: RolesForm,
        meta: { requiresAuth: true }
    },
    {
        path: '/roles/:id/editar',
        name: 'RolesEdit',
        component: RolesForm,
        meta: { requiresAuth: true }
    },
    // Rutas de Programas
    {
        path: '/programas',
        name: 'ProgramsIndex',
        component: ProgramsIndex,
        meta: { requiresAuth: true }
    },
    {
        path: '/programas/crear',
        name: 'ProgramsCreate',
        component: ProgramsForm,
        meta: { requiresAuth: true }
    },
    {
        path: '/programas/:id/editar',
        name: 'ProgramsEdit',
        component: ProgramsForm,
        meta: { requiresAuth: true }
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

// Mapeo de slugs de programas a rutas
const programSlugToRoute = {
    'usuarios': ['/usuarios', '/usuarios/crear', '/usuarios/:id/editar'],
    'programas': ['/programas', '/programas/crear', '/programas/:id/editar'],
    'roles': ['/roles', '/roles/crear', '/roles/:id/editar']
};

// Función para verificar si el usuario tiene acceso a una ruta
const hasAccessToRoute = (path) => {
    const programs = authService.getPrograms();
    
    // Si no hay programas, no tiene acceso
    if (!programs || programs.length === 0) {
        return false;
    }

    // Verificar si la ruta corresponde a algún programa
    for (const [slug, routes] of Object.entries(programSlugToRoute)) {
        const hasProgram = programs.some(p => p.slug === slug);
        if (hasProgram) {
            // Verificar si la ruta actual coincide con alguna de las rutas del programa
            for (const route of routes) {
                // Convertir ruta con parámetros a regex
                const routePattern = route.replace(/:[^/]+/g, '[^/]+');
                const regex = new RegExp(`^${routePattern}$`);
                if (regex.test(path)) {
                    return true;
                }
            }
        }
    }

    // Si es el dashboard, siempre permitir si está autenticado
    if (path === '/dashboard' || path === '/') {
        return true;
    }

    return false;
};

// Guard de navegación para proteger rutas
router.beforeEach(async (to, from, next) => {
    const isAuthenticated = authService.isAuthenticated();
    const requiresAuth = to.meta.requiresAuth;

    // Si la ruta requiere autenticación y el usuario no está autenticado
    if (requiresAuth && !isAuthenticated) {
        next({ name: 'Login' });
        return;
    }

    // Si el usuario está autenticado y trata de ir al login, redirigir al dashboard
    if (to.name === 'Login' && isAuthenticated) {
        next({ name: 'Dashboard' });
        return;
    }

    // Si la ruta requiere autenticación, verificar acceso a programas
    if (requiresAuth && isAuthenticated) {
        // Cargar programas si no están en localStorage
        const programs = authService.getPrograms();
        if (!programs || programs.length === 0) {
            try {
                await authService.getPrograms();
            } catch (error) {
                console.error('Error al cargar programas:', error);
            }
        }

        // Verificar acceso a la ruta
        if (!hasAccessToRoute(to.path)) {
            // Si no tiene acceso, redirigir al dashboard
            next({ name: 'Dashboard' });
            return;
        }
    }

    next();
});

export default router;
