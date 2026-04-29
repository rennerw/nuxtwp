<!-- components/HelloWorld.vue -->

<template>
  <div>
    <h1>{{ greeting }}</h1>
    <p>{{ message }}</p>
  </div>
</template>

<script>
export default {
  data() {
    return {
      greeting: 'Hello from HelloWorld component!',
      message: 'This is a Vue.js component used in a Nuxt.js page.',
    };
  },
};
</script>

<style scoped>
/* Add component-specific styles if needed */
</style>