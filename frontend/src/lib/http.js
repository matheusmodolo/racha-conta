import axios from "axios";

const http = axios.create({
    baseURL: "/api",
    // Na mesma origem os dois já são o padrão
    withCredentials: true,
    withXSRFToken: true,
    headers: {
        // Faz o Laravel devolver os erros em JSON, sem redirect
        Accept: "application/json",
    },
});

// Grava o cookie XSRF-TOKEN
// Essa rota fica fora do /api, por isso o baseURL "/"
export function fetchCsrfCookie() {
    return http.get("/sanctum/csrf-cookie", { baseURL: "/" });
}

export default http;
