<script setup>
import { ref, onMounted, onUnmounted, computed } from "vue";
import { getGroup, createInvitation } from "../api/groups";

// Props vêm de fora (aqui, o :id da rota via props: true) e são só leitura
const props = defineProps({ id: { type: String, required: true } });

// Ref é estado que o próprio componente controla e altera
// No script se lê e escreve com .value, no template o Vue desembrulha sozinho
const group = ref(null);
const loading = ref(true);
const loadError = ref("");

const invite = ref(null);
const inviteLoading = ref(false);
const inviteError = ref("");

// "" | "copied" | "failed"
const copyStatus = ref("");
// O timer não aparece na tela, então não precisa ser reativo
let copyTimer = null;

// Computed é valor derivado de outros reativos, nunca atribuído direto
// O Vue guarda o resultado e só recalcula quando invite muda
const inviteUrl = computed(() => invite.value ? `${window.location.origin}/invite/${invite.value.token}` : "");
const inviteExpiresAt = computed(() => invite.value ? new Date(invite.value.expires_at).toLocaleString("pt-BR") : "");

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

async function generateInvite() {
    inviteLoading.value = true;
    inviteError.value = "";
    copyStatus.value = "";

    try {
        invite.value = await createInvitation(props.id);
    } catch (error) {
        if (error.status === 403) {
            inviteError.value = "Você não participa deste grupo.";
        } else {
            inviteError.value = "Não foi possível gerar o convite para o grupo.";
        }
    } finally {
        inviteLoading.value = false;
    }
}

async function copyInviteUrl() {
    clearTimeout(copyTimer);

    try {
        await navigator.clipboard.writeText(inviteUrl.value);
        copyStatus.value = "copied";
        copyTimer = setTimeout(() => (copyStatus.value = ""), 2000);
    } catch {
        copyStatus.value = "failed";
    }
}

// Roda uma vez, quando o componente já está na tela
onMounted(loadGroup);

// Roda quando o componente sai da tela
onUnmounted(() => clearTimeout(copyTimer));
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

            <div>
                <button class="rounded bg-black px-4 py-2 text-white disabled:opacity-50 cursor-pointer"
                    :disabled="inviteLoading" @click="generateInvite">
                    Gerar link de convite
                </button>
                <p v-if="inviteLoading">Gerando...</p>
                <p v-else-if="inviteError" class="text-sm text-red-600">{{ inviteError }}</p>
                <div v-if="invite">
                    <span>Link: </span>
                    <input readonly :value="inviteUrl" @focus="$event.target.select()" class="w-100">
                    <p>Válido até: {{ inviteExpiresAt }}</p>
                    <button type="button" class="px-2 py-1 border rounded cursor-pointer" @click="copyInviteUrl">
                        Copiar
                    </button>
                    <span v-if="copyStatus === 'copied'" class="text-sm text-green-600">Copiado!</span>
                    <span v-else-if="copyStatus === 'failed'" class="text-sm text-red-600">
                        Não foi possível copiar. Selecione o link e copie manualmente.
                    </span>
                </div>
            </div>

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
            <RouterLink :to="{ name: 'home' }" class="text-sm underline">Voltar para meus grupos</RouterLink>
        </template>
    </main>
</template>
