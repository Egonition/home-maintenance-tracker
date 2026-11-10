
<template>
  <header class="navbar">
    <div class="nav-container">
      <RouterLink to="/dashboard" class="brand">
        Home Maintenance Tracker
      </RouterLink>

      <nav>
        <RouterLink to="/dashboard">Dashboard</RouterLink>
        <RouterLink to="/tasks/new">Add Task</RouterLink>
        <RouterLink to="/history">History</RouterLink>
        <RouterLink to="/archived">Archived</RouterLink>
        <RouterLink to="/login">Login</RouterLink>
      </nav>
    </div>
  </header>
</template>

<style scoped>
.navbar {
  background-color: #2563eb;
  color: white;
  padding: 18px 24px;
}

.nav-container {
  max-width: 1200px;
  margin: auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
}

.brand {
  font-size: 20px;
  font-weight: bold;
}

nav {
  display: flex;
  gap: 24px;
  flex-wrap: wrap;
}

a {
  color: white;
  text-decoration: none;
}

nav a.router-link-active {
  text-decoration: underline;
}

@media (max-width: 650px) {
  .nav-container {
    flex-direction: column;
  }
}
</style>
