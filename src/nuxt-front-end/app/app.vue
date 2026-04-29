<style>
@import 'primeicons/primeicons.css';

body {
  background-color: #f0f0f0;
  color: #333;
}

*{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: Helvetica, Arial, sans-serif;
}

h1 { font-size: 2rem; font-weight: bold; }
h2 { font-size: 1.5rem; font-weight: bold; }
h3 { font-size: 1.25rem; font-weight: bold; }

#nav-app{
  min-height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: black;
  background-color: white;
}

#nav-app a:hover{
  font-size: 1.10rem;
}

#nav-app a:nth-child(n + 2){
  border-left: 1px solid black;
  padding-left: 5px;
  margin-left: 5px;
}


</style>
<template>
  <nav id="nav-app">
    <NuxtLink to="/">Início</NuxtLink>
    <NuxtLink to="/funcionarios/list">Lista Funcionários</NuxtLink>
  </nav>
  <div style="padding: 20px;">
    <NuxtRouteAnnouncer />
    <NuxtPage />
  </div>
</template>
