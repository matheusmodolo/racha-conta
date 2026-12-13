// Volta pro ?redirect= do guard, só se for caminho interno (evita open redirect)
export function redirectTarget(redirect) {
    const isInternalPath =
        typeof redirect === "string" &&
        redirect.startsWith("/") &&
        !redirect.startsWith("//");

    return isInternalPath ? redirect : { name: "home" };
}
