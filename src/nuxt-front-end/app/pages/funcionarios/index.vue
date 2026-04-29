<script scope="ts">
import HelloWorld from "../../components/HelloWorld.vue";

export default {
  components: {
    'hello-world': HelloWorld, // Register the component
  },
};

</script>

<template>
  <div>
    <h1>Index Funcionários</h1>
    <NuxtPage />
  </div>
</template>