<script setup>
import PetugasSidebar from "@/Components/PetugasSidebar.vue";
</script>

<template>
    <div class="petugas-layout">
        <PetugasSidebar />

        <main class="main-content">
            <slot />
        </main>
    </div>
</template>

<style scoped>
.petugas-layout {
    min-height: 100vh;
    background: #f8f4f5;
}

.main-content {
    margin-left: 270px;
    min-height: 100vh;
    padding: 30px;
}
</style>
