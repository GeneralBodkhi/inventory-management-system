// src/router/routes.js

export const routes = [
  {
    path: '/login',
    name: 'login',
    component: () => import('@/views/auth/LoginView.vue'),
    meta: { layout: 'AuthLayout', guestOnly: true }
  },
  {
    path: '/',
    name: 'dashboard',
    component: () => import('@/views/dashboard/DashboardView.vue'),
    meta: { layout: 'AppLayout', requiresAuth: true }
  },
  {
    path: '/warehouse',
    name: 'warehouse',
    component: () => import('@/modules/warehouse/WarehouseListView.vue'),
    meta: { layout: 'AppLayout', requiresAuth: true }
  },
  {
    path: '/students',
    name: 'students',
    component: () => import('@/views/students/StudentsView.vue'),
    meta: { layout: 'AppLayout', requiresAuth: true, roles: ['superadmin', 'admin'] }
  },

  {
    path: '/projects',
    name: 'projects',
    component: () => import('@/modules/projects/ProjectsView.vue'),
    meta: { layout: 'AppLayout', requiresAuth: true }
  },

  {
    path: '/branches',
    name: 'branches',
    component: () => import('@/views/branches/BranchesView.vue'),
    meta: { 
      layout: 'AppLayout', 
      requiresAuth: true, 
      roles: ['superadmin', 'admin']
    }
  },
  {
    path: '/users',
    name: 'users',
    component: () => import('@/views/users/UsersView.vue'),
    meta: { 
      layout: 'AppLayout', 
      requiresAuth: true, 
      roles: ['superadmin'] 
    }
  },
  {
    path: '/kits/assembly',
    name: 'kit-assembly',
    component: () => import('@/modules/kits/KitAssemblyView.vue'),
    meta: { layout: 'AppLayout', requiresAuth: true, roles: ['superadmin', 'admin'] }
  },
  {
    path: '/parts/types',
    name: 'part-types',
    component: () => import('@/views/parts/PartTypesView.vue'),
    meta: { layout: 'AppLayout', requiresAuth: true }
  },
  {
    path: '/kits/items',
    name: 'kit-items',
    component: () => import('@/modules/kits/KitItemsView.vue'),
    meta: { layout: 'AppLayout', requiresAuth: true }
  },
  {
    path: '/warehouse/parts',
    name: 'warehouse-parts',
    component: () => import('@/views/warehouse/WarehousePartsView.vue'),
    meta: { layout: 'AppLayout', requiresAuth: true }
  },
  {
    path: '/warehouse/kits',
    name: 'warehouse-kits',
    component: () => import('@/views/warehouse/WarehouseKitsView.vue'),
    meta: { layout: 'AppLayout', requiresAuth: true }
  },

  {
    path: '/:pathMatch(.*)*',
    redirect: '/'
  }
];