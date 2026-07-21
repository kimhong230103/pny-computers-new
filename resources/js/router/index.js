import { createRouter, createWebHistory } from "vue-router";
import ProductCard from "../pages/ProductCard.vue";
import Cart from "../pages/Cart.vue";
import Dashboard from "../pages/Dashboard.vue";
import Homepage from "../pages/Homepage.vue";
import PublicProducts from "../pages/PublicProducts.vue";
import PublicCategory from "../pages/PublicCategory.vue";
import PublicBrand from "../pages/PublicBrand.vue";
import PublicDiscountedProducts from "../pages/PublicDiscountedProducts.vue";

import Teams from "../pages/Teams.vue";
import Users from "../pages/Users.vue";
import Roles from "../pages/Roles.vue";
import Permissions from "../pages/Permissions.vue";
import RolePermissions from "../pages/RolePermissions.vue";
import Settings from "../pages/Settings.vue";
import Fits from "../pages/Fits.vue";
import Profile from "../pages/Profile.vue";
import UpdateProfile from "../pages/UpdateProfile.vue";
import ChangePassword from "../pages/ChangePassword.vue";
import Login from "../pages/Login.vue";
import ForgotPassword from "../pages/ForgotPassword.vue";
import ResetPassword from "../pages/ResetPassword.vue";
import Categories from "../pages/Categories.vue";
import Brands from "../pages/Brands.vue";
import CategoryBrands from "../pages/CategoryBrands.vue";
import Products from "../pages/Products.vue";
import Contents from "../pages/Contents.vue";
import Banners from "../pages/Banners.vue";

const routes = [
    { path: "/", name: "Homepage", component: Homepage },
    { path: "/products", name: "PublicProducts", component: PublicProducts },
    {
        path: "/category/:categoryId",
        name: "PublicCategory",
        component: PublicCategory,
    },
    { path: "/brand/:brandId", name: "PublicBrand", component: PublicBrand },
    {
        path: "/discounted",
        name: "PublicDiscountedProducts",
        component: PublicDiscountedProducts,
    },
    {
    path:'/products',
    name:'products',
    component:ProductsPage
},
    {
    path: '/cart',
    name: 'cart',
    component: Cart,
},

    { path: "/login", name: "Login", component: Login },
    {
        path: "/forgot-password",
        name: "ForgotPassword",
        component: ForgotPassword,
    },
    {
        path: "/reset-password",
        name: "ResetPassword",
        component: ResetPassword,
    },
    { path: "/admin", name: "Dashboard", component: Dashboard },
    { path: "/admin/teams", name: "Teams", component: Teams },
    { path: "/admin/users", name: "Users", component: Users },
    { path: "/admin/roles", name: "Roles", component: Roles },
    { path: "/admin/permissions", name: "Permissions", component: Permissions },
    {
        path: "/admin/role-permissions",
        name: "RolePermissions",
        component: RolePermissions,
    },
    { path: "/admin/settings", name: "Settings", component: Settings },
    { path: "/admin/profile", name: "Profile", component: Profile },
    {
        path: "/admin/profile/update",
        name: "UpdateProfile",
        component: UpdateProfile,
    },
    {
        path: "/admin/profile/change-password",
        name: "ChangePassword",
        component: ChangePassword,
    },
    { path: "/admin/categories", name: "Categories", component: Categories },
    { path: "/admin/brands", name: "Brands", component: Brands },
    {
        path: "/admin/category-brands",
        name: "CategoryBrands",
        component: CategoryBrands,
    },
    { path: "/admin/products", name: "Products", component: Products },
    { path: "/admin/contents", name: "Contents", component: Contents },
    { path: "/admin/banners", name: "Banners", component: Banners },
    { path: "/:pathMatch(.*)*", name: "NotFound", component: Dashboard },
    
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
