import httpClient from "../../services/httpClient";

export const getIslands = async (token) => {
    const response = await httpClient.get("/treks", {
        headers: { Authorization: `Bearer ${token}` },
    });

    const treks = response.data;

    // Extraemos islands desde municipality
    const allIslands = treks.map(trek => trek.municipality?.island)

    // Filtramos duplicados por id
    const uniqueIslands = allIslands.filter(
    (island, index, self) =>
        index === self.findIndex(i => i.id === island.id)
    );

    // Solo los 5 primeros
    return uniqueIslands.slice(0, 5);
};

export const getTreksByIsland = async (islandId, token) => {
    const response = await httpClient.get("/treks", {
        headers: { Authorization: `Bearer ${token}` },
    });

    const idNumber = Number(islandId); // convierte Id a numero por si viene como string

    // Filtramos solo los treks que pertenecen a la isla
    const treksOfIsland = response.data.filter(
        trek => trek.municipality?.island?.id === idNumber
    );

    return treksOfIsland;
};
