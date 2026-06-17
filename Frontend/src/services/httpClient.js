import axios from "axios";

const httpClient = axios.create({
  baseURL: "http://baleartrek.test/api",
  headers: {
    "Content-Type": "application/json",
    Accept: "application/json",
  },
});

// Agregar automáticamente el Bearer token
httpClient.interceptors.request.use((config) => {
  const token = localStorage.getItem("token");

  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }

  return config;
});

export default httpClient;
