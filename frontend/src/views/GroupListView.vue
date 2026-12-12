<script setup>
import { ref, onMounted } from "vue";
import { listGroups, createGroup } from "../api/groups";
import { useRouter } from "vue-router";

const router = useRouter();

// Lista
const groups = ref([]);
const loading = ref(true);
const loadError = ref("");

// Form
const name = ref("");
const errors = ref({});
const generalError = ref("");
const submitting = ref(false);

async function loadGroups() {
    loading.value = true;
    loadError.value = "";

    try {
        groups.value = await listGroups();
    } catch {
        loadError.value = "Não foi possível carregar seus grupos.";
    } finally {
        loading.value = false;
    }
}

async function submit() {
    submitting.value = true;
    errors.value = {};
    generalError.value = "";

    try {
        const group = await createGroup(name.value);
        name.value = "";

        router.push({ name: "group", params: { id: group.id } });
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

onMounted(loadGroups);
</script>

<template>
    <main class="mx-auto mt-8 max-w-2xl px-4">
        <h1 class="mb-6 text-2xl font-semibold">Meus grupos</h1>

        <form class="mb-8 flex gap-2" @submit.prevent="submit">
            <div class="flex-1">
                <label for="name" class="sr-only">Nome do grupo</label>
                <input id="name" v-model="name" type="text" required maxlength="255" placeholder="Ex.: Viagem pra praia"
                    class="w-full rounded border px-3 py-2" />
                <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name[0] }}</p>
                <p v-if="generalError" class="mt-1 text-sm text-red-600">{{ generalError }}</p>
            </div>

            <button type="submit" :disabled="submitting"
                class="h-fit cursor-pointer rounded bg-black px-4 py-2 text-white disabled:opacity-50">
                {{ submitting ? "Criando..." : "Criar grupo" }}
            </button>
        </form>

        <p v-if="loading" class="text-sm text-gray-500">Carregando...</p>

        <p v-else-if="loadError" class="text-sm text-red-600">{{ loadError }}</p>

        <p v-else-if="groups.length === 0" class="text-sm text-gray-500">
            Você ainda não tem grupos. Crie o primeiro acima.
        </p>

        <ul v-else class="divide-y rounded border">
            <li v-for="group in groups" :key="group.id">
                <RouterLink :to="{ name: 'group', params: { id: group.id } }"
                    class="flex justify-between px-4 py-3 hover:bg-gray-50">
                    <span>{{ group.name }}</span>
                    <span class="text-sm text-gray-500">{{ group.members_count }} membro(s)</span>
                </RouterLink>
            </li>
        </ul>
    </main>
</template>
