<!-- src/App.vue -->
<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import AuthLayout from '@/layouts/AuthLayout.vue';
import AppLayout from '@/layouts/AppLayout.vue';

const route = useRoute();

const layouts = {
  AuthLayout,
  AppLayout
};

const currentLayout = computed(() => {
  const layoutName = route.meta.layout;
  return layouts[layoutName] || AppLayout;
});
</script>

<template>
  <component :is="currentLayout">
    <router-view />
  </component>
</template>

<style>
html, body, #app {
  margin: 0;
  padding: 0;
  height: 100%;
  font-family: system-ui, -apple-system, sans-serif;
  background-color: #f3f4f6;
}
</style>