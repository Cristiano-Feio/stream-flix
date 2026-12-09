// The ONE place where the frontend talks to the API.
// Every page imports apiGet / apiPost / apiPatch / apiDelete from here.

export const API_BASE_URL = "http://localhost:8081/api";
export const TOKEN_KEY = "authToken";

async function request(method: string, path: string, body?: unknown) {
  const token = localStorage.getItem(TOKEN_KEY);

  const res = await fetch(`${API_BASE_URL}${path}`, {
    method,
    headers: {
      "Content-Type": "application/json",
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
    },
    ...(body !== undefined ? { body: JSON.stringify(body) } : {}),
  });

  if (!res.ok) {
    // try to get the error message from the API
    let errorMessage = `API error ${res.status}`;
    try {
      const errorData = await res.json();
      if (errorData.error) {
        errorMessage = errorData.error;
      }
    } catch {
      errorMessage = res.statusText || `API error ${res.status}`;
    }

    const error = new Error(errorMessage);
    (error as any).status = res.status;
    (error as any).response = res;
    throw error;
  }

  // 204 No Content has no body
  if (res.status === 204) {
    return null;
  }
  return res.json();
}

export const apiGet = (path: string) => request("GET", path);
export const apiPost = (path: string, body: unknown) => request("POST", path, body);
export const apiPatch = (path: string, body: unknown) => request("PATCH", path, body);
export const apiDelete = (path: string) => request("DELETE", path);
