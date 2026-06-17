import axios from "axios";

const API_URL = "http://baleartrek.test"; // solo web, sin /api

export const loginApi = async (email, password) => {
    return axios.post(
        `${API_URL}/api/login`,
        { email, password },
        { withCredentials: true }
    ).then(response => response.data);
}

export const register = async (formData) => {
    return axios.post(
        `${API_URL}/api/register`,
        formData, // <--- Enviamos el objeto directamente
        { withCredentials: true }
    ).then(response => response.data);
}