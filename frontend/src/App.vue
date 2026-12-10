<script setup>
import { useRouter } from "vue-router";
import { useAuthStore } from "./stores/auth";

const auth = useAuthStore();
const router = useRouter();

async function logout() {
    await auth.logout();
    router.replace({ name: "login" });
}
</script>

<template>
    <!-- Some nas telas de login e registro -->
    <header v-if="auth.isLoggedIn" class="border-b">
        <div class="mx-auto flex max-w-2xl items-center justify-between px-4 py-3">
            <RouterLink :to="{ name: 'home' }" class="font-semibold">Racha Conta</RouterLink>

            <div class="flex items-center gap-3 text-sm">
                <span>{{ auth.user.name }}</span>
                <button class="cursor-pointer underline" @click="logout">Sair</button>
            </div>
        </div>
    </header>

    <RouterView />
</template>
