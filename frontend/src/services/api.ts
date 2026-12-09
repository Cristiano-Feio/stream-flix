import axios, { InternalAxiosRequestConfig, AxiosResponse } from "axios";

const API_URL = "http://localhost:8081";

const api = axios.create({
  baseURL: API_URL,
  headers: { "Content-Type": "application/json" },
});

// Add token to requests
api.interceptors.request.use((config: InternalAxiosRequestConfig) => {
  const token = localStorage.getItem("token");
  if (token) config.headers.Authorization = `Bearer ${token}`;
  return config;
});

// Handle 401 errors
api.interceptors.response.use(
  (response: AxiosResponse) => response,
  (error: any) => {
    if (error.response?.status === 401) {
      localStorage.removeItem("token");
      window.location.href = "/login";
    }
    return Promise.reject(error);
  }
);

export const authAPI = {
  register: (data: any) => api.post("/api/auth/register", data),
  login: (data: any) => api.post("/api/auth/login", data),
  verifyEmail: (token: string) => api.get(`/api/auth/verify?token=${token}`),
};

export const titlesAPI = {
  getAll: (params?: any) => api.get("/api/titles", { params }),
  getOne: (id: number) => api.get(`/api/titles/${id}`),
  create: (data: any) => api.post("/api/titles", data),
};

export const profilesAPI = {
  getAll: (accountId: number) => api.get(`/api/accounts/${accountId}/profiles`),
  create: (accountId: number, data: any) =>
    api.post(`/api/accounts/${accountId}/profiles`, data),
  update: (id: number, data: any) => api.patch(`/api/profiles/${id}`, data),
  delete: (id: number) => api.delete(`/api/profiles/${id}`),
};

export default api;
