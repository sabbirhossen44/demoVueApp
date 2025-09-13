import { createRouter, createWebHistory } from 'vue-router';

import Home from '../pages/Home.vue';
import About from '../pages/About.vue';
import Category from '../pages/Category.vue';
import CategoryDetails from '../pages/CategoryDetails.vue';

const routes = [
    { path: '/', name: 'home', component: Home },
    { path: '/about', name: 'about', component: About },
    { path: '/category', name: 'category', component: Category },
    { path: '/category/:id/details', name: 'category-details', component: CategoryDetails },


];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
