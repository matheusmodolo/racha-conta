<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import { acceptInvitation } from "../api/groups";

const props = defineProps({ token: { type: String, required: true } });

const router = useRouter();

const submitting = ref(false);
const errorMessage = ref("");

async function accept() {
    submitting.value = true;
    errorMessage.value = "";

    try {
        const group = await acceptInvitation(props.token);
        // Com replace o "voltar" não cai de novo no aceite
        router.replace({ name: "group", params: { id: group.id } });
    } catch (error) {
        if (error.status === 404) {
            errorMessage.value = "Convite inválido.";
        } else if (error.status === 410) {
            errorMessage.value = error.response.data.message;
        } else {
            errorMessage.value = "Não foi possível aceitar o convite. Tente novamente.";
        }
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <main class="mx-auto mt-16 max-w-sm px-4">
        <h1 class="mb-2 text-2xl font-semibold">Convite para grupo</h1>
        <p class="mb-6 text-sm text-gray-600">Você recebeu um convite para participar de um grupo de despesas.</p>

        <button :disabled="submitting" @click="accept"
            class="w-full rounded bg-black py-2 text-white disabled:opacity-50 cursor-pointer">
            {{ submitting ? "Entrando..." : "Entrar no grupo" }}
        </button>

        <div v-if="errorMessage" class="mt-4">
            <p class="mb-2 text-sm text-red-600">{{ errorMessage }}</p>
            <RouterLink :to="{ name: 'home' }" class="text-sm underline">Voltar para meus grupos</RouterLink>
        </div>
    </main>
</template>
