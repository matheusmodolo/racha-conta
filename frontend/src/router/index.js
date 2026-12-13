import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from "../stores/auth";

const routes = [
    {
        path: "/",
        name: "home",
        // Lazy loading
        component: () => import("../views/GroupListView.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/login",
        name: "login",
        component: () => import("../views/LoginView.vue"),
        meta: { guestOnly: true },
    },
    {
        path: "/register",
        name: "register",
        component: () => import("../views/RegisterView.vue"),
        meta: { guestOnly: true },
    },
    {
        path: "/groups/:id(\\d+)",
        name: "group",
        props: true,
        component: () => import("../views/GroupDetailView.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/invite/:token",
        name: "invitation",
        props: true,
        component: () => import("../views/InvitationView.vue"),
        meta: { requiresAuth: true },
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// UX
router.beforeEach(async (to) => {
    // Dentro do guard
    const auth = useAuthStore();

    // Ao recarregar a página a store zera, mas o cookie de sessão continua válido
    if (!auth.hasCheckedSession) {
        await auth.fetchUser();
    }

    if (to.meta.requiresAuth && !auth.isLoggedIn) {
        // Voltar a rota depois do login
        return { name: "login", query: { redirect: to.fullPath } };
    }

    if (to.meta.guestOnly && auth.isLoggedIn) {
        return { name: "home" };
    }
});

export default router;
