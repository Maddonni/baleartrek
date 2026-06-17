import httpClient from "../../services/httpClient";

export const getUser = async (userId, token) => {
    const idNumber = Number(userId);
    
    const response = await httpClient.get("/user/"+idNumber, {
        headers: { Authorization: `Bearer ${token}` },
    });

    const user = response.data.data

    if (!user) return [];

    return user || [];
};

export const updateUser = async (userId, name, lastname, dni, email, phone, password, token) => {
    const response = await httpClient.patch(`/user/${Number(userId)}`, 
        { name, lastname, dni, email, phone, password },
        { headers: { Authorization: `Bearer ${token}` } }
    );
    return response.data;
};
