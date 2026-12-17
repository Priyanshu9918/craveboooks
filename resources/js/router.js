import { createRouter, createWebHistory } from 'vue-router';
import { currentUser, dashboardRoute, restoreSession } from './auth';
import PublicLayout from './layouts/PublicLayout.vue';
import AuthorLayout from './layouts/AuthorLayout.vue';
import AdminLayout from './layouts/AdminLayout.vue';
import HomePage from './pages/public/HomePage.vue';
import BooksPage from './pages/public/BooksPage.vue';
import BookDetailPage from './pages/public/BookDetailPage.vue';
import ContactPage from './pages/public/ContactPage.vue';
import LoginPage from './pages/auth/LoginPage.vue';
import RegisterPage from './pages/auth/RegisterPage.vue';
import NotFoundPage from './pages/NotFoundPage.vue';
import AuthorOverviewPage from './pages/author/AuthorOverviewPage.vue';
import AuthorBooksPage from './pages/author/AuthorBooksPage.vue';
import AuthorBookFormPage from './pages/author/AuthorBookFormPage.vue';
import PromotionPlansPage from './pages/author/PromotionPlansPage.vue';
import CheckoutPage from './pages/author/CheckoutPage.vue';
import AuthorOrdersPage from './pages/author/AuthorOrdersPage.vue';
import AdminOverviewPage from './pages/admin/AdminOverviewPage.vue';
import AdminAuthorsPage from './pages/admin/AdminAuthorsPage.vue';
import AdminOrdersPage from './pages/admin/AdminOrdersPage.vue';
import AdminInquiriesPage from './pages/admin/AdminInquiriesPage.vue';
import AdminSubscribersPage from './pages/admin/AdminSubscribersPage.vue';

const router = createRouter({
    history: createWebHistory(),
    scrollBehavior: () => ({ top: 0, behavior: 'smooth' }),
    routes: [
        {
            path: '/',
            component: PublicLayout,
            children: [
                { path: '', name: 'home', component: HomePage },
                { path: 'books', name: 'books', component: BooksPage },
                { path: 'books/:id', name: 'book-detail', component: BookDetailPage },
                { path: 'contact', name: 'contact', component: ContactPage },
                { path: 'login', name: 'login', component: LoginPage, meta: { guestOnly: true } },
                { path: 'register', name: 'register', component: RegisterPage, meta: { guestOnly: true } },
            ],
        },
        {
            path: '/author',
            component: AuthorLayout,
            meta: { requiresAuth: true, role: 'author' },
            children: [
                { path: '', name: 'author.dashboard', component: AuthorOverviewPage },
                { path: 'books', name: 'author.books', component: AuthorBooksPage },
                { path: 'books/new', name: 'author.book-create', component: AuthorBookFormPage },
                { path: 'books/:id/edit', name: 'author.book-edit', component: AuthorBookFormPage },
                { path: 'promotions', name: 'author.promotions', component: PromotionPlansPage },
                { path: 'checkout', name: 'author.checkout', component: CheckoutPage },
                { path: 'orders', name: 'author.orders', component: AuthorOrdersPage },
            ],
        },
        {
            path: '/admin',
            component: AdminLayout,
            meta: { requiresAuth: true, role: 'admin' },
            children: [
                { path: '', name: 'admin.dashboard', component: AdminOverviewPage },
                { path: 'authors', name: 'admin.authors', component: AdminAuthorsPage },
                { path: 'orders', name: 'admin.orders', component: AdminOrdersPage },
                { path: 'inquiries', name: 'admin.inquiries', component: AdminInquiriesPage },
                { path: 'subscribers', name: 'admin.subscribers', component: AdminSubscribersPage },
            ],
        },
        { path: '/:pathMatch(.*)*', name: 'not-found', component: NotFoundPage },
    ],
});

router.beforeEach(async (to) => {
    if (!to.meta.requiresAuth && !to.meta.guestOnly) {
        return true;
    }

    const user = await restoreSession();

    if (to.meta.guestOnly && user) {
        return dashboardRoute(user);
    }

    if (to.meta.requiresAuth && !user) {
        return { name: 'login', query: { redirect: to.fullPath } };
    }

    if (to.meta.role && user?.role !== to.meta.role) {
        return dashboardRoute(user);
    }

    return true;
});

export default router;
