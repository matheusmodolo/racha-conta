<script setup>
import { useRouter } from "vue-router";
import { useAuthStore } from "../stores/auth";

const auth = useAuthStore();
const router = useRouter();

// O guard já buscou o usuário
async function logout() {
    await auth.logout();
    router.replace({ name: "login" });
}
</script>

<template>
    <main class="mx-auto mt-16 max-w-sm px-4">
        <h1 class="mb-2 text-2xl font-semibold">Olá, {{ auth.user.name }}</h1>
        <button class="underline" @click="logout">Sair</button>
    </main>
</template>
