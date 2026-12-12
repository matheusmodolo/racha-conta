<script setup>
import { ref, onMounted } from "vue";
import { getGroup } from "../api/groups";

const props = defineProps({ id: { type: String, required: true } });

const group = ref(null);
const loading = ref(true);
const loadError = ref("");

async function loadGroup() {
    loading.value = true;
    loadError.value = "";

    try {
        group.value = await getGroup(props.id);
    } catch (error) {
        if (error.status === 403) {
            loadError.value = "Você não participa deste grupo.";
        } else if (error.status === 404) {
            loadError.value = "Grupo não encontrado.";
        } else {
            loadError.value = "Não foi possível carregar o grupo.";
        }
    } finally {
        loading.value = false;
    }
}

onMounted(loadGroup);
</script>

<template>
    <main class="mx-auto mt-8 max-w-2xl px-4">
        <p v-if="loading" class="text-sm text-gray-500">Carregando...</p>

        <div v-else-if="loadError">
            <p class="mb-4 text-sm text-red-600">{{ loadError }}</p>
            <RouterLink :to="{ name: 'home' }" class="text-sm underline">Voltar para meus grupos</RouterLink>
        </div>

        <template v-else>
            <h1 class="mb-6 text-2xl font-semibold">{{ group.name }}</h1>

            <section class="mb-8">
                <h2 class="mb-2 text-xl font-semibold">Membros</h2>
                <ul class="divide-y rounded border">
                    <li v-for="member in group.members" :key="member.id" class="flex justify-between px-4 py-3">
                        <span>
                            {{ member.name }}
                            <span v-if="member.id === group.owner_id" class="text-sm text-gray-500">(criador)</span>
                        </span>
                        <span class="text-sm text-gray-500">{{ member.email }}</span>
                    </li>
                </ul>
            </section>

            <section>
                <h2 class="mb-2 text-xl font-semibold">Despesas</h2>
                <p class="text-sm text-gray-500">Em breve.</p>
            </section>
        </template>
    </main>
</template>
