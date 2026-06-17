import httpClient from "../../services/httpClient";

export const getTreksByRating = async (token) => {
    const response = await httpClient.get("/treks", {
        headers: { Authorization: `Bearer ${token}` },
    });

    // Pillamos los 5 treks mejor puntuados
    const primeros5 = [...response.data]
        // Ordenamos de mayor a menor
        .sort((a, b) => b.totalScore - a.totalScore)

    return primeros5;
};

export const getCommentsByTrek = async (trekId, token) => {
    const response = await httpClient.get("/treks", {
        headers: { Authorization: `Bearer ${token}` },
    });

    const idNumber = Number(trekId);

    // Buscar el trek correcto
    const trek = response.data.find(
        trek => trek.id === idNumber
    );

    // Extraer todos los comments de todos los meetings
    const allComments = trek.meetings
        .flatMap(meeting => meeting.comments || [])
        .filter(comment => comment.status === "y");

    return allComments;
};


export const getInterestingPlacesByTrek = async (trekId, token) => {
    const response = await httpClient.get("/treks", {
        headers: { Authorization: `Bearer ${token}` },
    });

    const idNumber = Number(trekId);

    // Buscar el trek correcto
    const trek = response.data.find(
        trek => trek.id === idNumber
    );

    // Si no existe, devolver array vacío
    if (!trek) return [];

    return trek.interesting_places || [];
};
