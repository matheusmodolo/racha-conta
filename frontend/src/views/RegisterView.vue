<script setup>
import { ref } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useAuthStore } from "../stores/auth";
import { redirectTarget } from "../lib/redirect";

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();

// O Laravel compara com "password" pela regra confirmed
const form = ref({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
});
const errors = ref({});
const generalError = ref("");
const submitting = ref(false);

async function submit() {
    submitting.value = true;
    errors.value = {};
    generalError.value = "";

    try {
        // O registro já loga o usuário
        await auth.register(form.value);
        router.replace(redirectTarget(route.query.redirect));
    } catch (error) {
        if (error.status === 422) {
            errors.value = error.response.data.errors;
        } else {
            generalError.value = "Erro inesperado. Tente novamente.";
        }
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <main class="mx-auto mt-16 max-w-sm px-4">
        <h1 class="mb-6 text-2xl font-semibold">Criar conta</h1>

        <form class="space-y-4" @submit.prevent="submit">
            <div>
                <label for="name" class="mb-1 block text-sm">Nome</label>
                <input id="name" v-model="form.name" type="text" autocomplete="name" required
                    class="w-full rounded border px-3 py-2" />
                <p v-if="errors.name" class="mt-1 text-sm text-red-600">
                    {{ errors.name[0] }}
                </p>
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm">E-mail</label>
                <input id="email" v-model="form.email" type="email" autocomplete="email" required
                    class="w-full rounded border px-3 py-2" />
                <p v-if="errors.email" class="mt-1 text-sm text-red-600">
                    {{ errors.email[0] }}
                </p>
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm">Senha</label>
                <input id="password" v-model="form.password" type="password" autocomplete="new-password" required
                    class="w-full rounded border px-3 py-2" />
                <!-- Senhas diferentes também caem em errors.password -->
                <p v-if="errors.password" class="mt-1 text-sm text-red-600">
                    {{ errors.password[0] }}
                </p>
            </div>

            <div>
                <label for="password_confirmation" class="mb-1 block text-sm">Confirmar senha</label>
                <input id="password_confirmation" v-model="form.password_confirmation" type="password"
                    autocomplete="new-password" required class="w-full rounded border px-3 py-2" />
            </div>

            <p v-if="generalError" class="text-sm text-red-600">{{ generalError }}</p>

            <button type="submit" :disabled="submitting"
                class="w-full rounded bg-black py-2 text-white disabled:opacity-50 cursor-pointer">
                {{ submitting ? "Criando conta..." : "Criar conta" }}
            </button>
        </form>

        <p class="mt-4 text-sm">
            Já tem conta?
            <RouterLink :to="{ name: 'login', query: route.query }" class="underline">Entrar</RouterLink>
        </p>
    </main>
</template>
