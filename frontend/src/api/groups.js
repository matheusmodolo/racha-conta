import http from "../lib/http";

export async function listGroups() {
    const response = await http.get("/groups");

    // Os resources do Laravel envelopam tudo em .data
    return response.data.data;
}

export async function createGroup(name) {
    const response = await http.post("/groups", { name });

    return response.data.data;
}

export async function getGroup(id) {
    const response = await http.get("/groups/" + id);

    return response.data.data;
}

export async function createInvitation(groupId) {
    const response = await http.post("/groups/" + groupId + "/invitations");

    return response.data.data;
}

export async function acceptInvitation(token) {
    const response = await http.post("/invitations/" + token + "/accept");

    return response.data.data;
}
