<script setup>
import { ref } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useAuthStore } from "../stores/auth";

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();

const form = ref({ email: "", password: "" });
// Formato do Laravel no 422: { campo: ["mensagem 1", "mensagem 2"] }
const errors = ref({});
// Erro que não pertence a um campo (429, 500, rede)
const generalError = ref("");
// Evita duplo submit enquanto a requisição está em andamento
const submitting = ref(false);

// Volta pro ?redirect= do guard, só se for caminho interno (evita open redirect)
function redirectTarget() {
    const redirect = route.query.redirect;
    const isInternalPath =
        typeof redirect === "string" &&
        redirect.startsWith("/") &&
        !redirect.startsWith("//");

    return isInternalPath ? redirect : { name: "home" };
}

async function submit() {
    submitting.value = true;
    errors.value = {}; // Limpa os erros da tentativa anterior
    generalError.value = "";

    try {
        await auth.login(form.value);
        // Com replace o "voltar" não cai de novo no login
        router.replace(redirectTarget());
    } catch (error) {
        if (error.status === 422) {
            // Validação (inclui "credenciais inválidas" em errors.email)
            errors.value = error.response.data.errors;
        } else if (error.status === 429) {
            generalError.value = "Muitas tentativas. Aguarde um minuto e tente de novo.";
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
        <h1 class="mb-6 text-2xl font-semibold">Entrar</h1>

        <form class="space-y-4" @submit.prevent="submit">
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
                <input id="password" v-model="form.password" type="password" autocomplete="current-password" required
                    class="w-full rounded border px-3 py-2" />
                <p v-if="errors.password" class="mt-1 text-sm text-red-600">
                    {{ errors.password[0] }}
                </p>
            </div>

            <p v-if="generalError" class="text-sm text-red-600">{{ generalError }}</p>

            <button type="submit" :disabled="submitting"
                class="w-full rounded bg-black py-2 text-white disabled:opacity-50 cursor-pointer">
                {{ submitting ? "Entrando..." : "Entrar" }}
            </button>
        </form>

        <p class="mt-4 text-sm">
            Não tem conta?
            <RouterLink :to="{ name: 'register' }" class="underline">Cadastre-se</RouterLink>
        </p>
    </main>
</template>
