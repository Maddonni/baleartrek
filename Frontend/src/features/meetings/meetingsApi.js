import httpClient from "../../services/httpClient";

export const getMeetingsByTrek = async (trekId, token) => {
    const response = await httpClient.get("/treks", {
        headers: { Authorization: `Bearer ${token}` },
    });

    const idNumber = Number(trekId);

    const trek = response.data.find(
        trek => trek.id === idNumber
    );

    if (!trek) return [];

    return trek.meetings || [];
};

export const getCommentByMeeting = async (meetingId, userId, token) => {
    const response = await httpClient.get("/treks", {
        headers: { Authorization: `Bearer ${token}` },
    });

    const idNumber = Number(meetingId);

    const allMeetings = response.data.flatMap(
        trek => trek.meetings || []
    );

    const meeting = allMeetings.find(
        meeting => meeting.id === idNumber
    );

    if (!meeting) return [];

    // Filtrar solo comentarios con status === "y"
    const filteredComments = (meeting.comments || []).filter(
        comment => comment.status === "y"
    );

    // Ordenar para que los comentarios del userId aparezcan primero
    return filteredComments.sort((a, b) => {
        if (a.user_id === userId && b.user_id !== userId) return -1;
        if (a.user_id !== userId && b.user_id === userId) return 1;
        return 0; // mantiene el orden relativo si ninguno o ambos son del userId
    });
};


export const getPendingComments = async (meetingId, userId, token) => {
    const response = await httpClient.get("/treks", {
        headers: { Authorization: `Bearer ${token}` },
    });

    const idNumber = Number(meetingId);

    const allMeetings = response.data.flatMap(
        trek => trek.meetings || []
    );

    const meeting = allMeetings.find(
        meeting => meeting.id === idNumber
    );

    if (!meeting) return [];

    // Filtrar comentarios con status "n" y del userId indicado
    return (meeting.comments || []).filter(
        comment => comment.status === "n" && comment.user_id === userId
    );
};

export const deleteComment = async (comment_id, token) => {
    const response = await httpClient.delete(`/comment/delete`, {
        headers: {
            Authorization: `Bearer ${token}`
        },
        data: {
            id: comment_id,
        }
    });

    return response.data;
};



export const getMeeting = async (meetingId, token) => {
    const response = await httpClient.get("/treks", {
        headers: { Authorization: `Bearer ${token}` },
    });

    const idNumber = Number(meetingId);

    const meeting = response.data
        .flatMap(trek => trek.meetings || [])
        .find(m => m.id === idNumber);


    if (!meeting) return [];

    return meeting || [];
};

export const registerToMeeting = async (meetingId, userId, token) => {
    const response = await httpClient.post(`/meeting/register`, {
            user_id: userId,
            meeting_id: meetingId
        },
        {
            headers: {
                Authorization: `Bearer ${token}`
            }
        }
    );

    return response.data;
};

export const unRegisterToMeeting = async (meetingId, userId, token) => {
    const response = await httpClient.delete(`/meeting/unregister`, {
        headers: {
            Authorization: `Bearer ${token}`
        },
        data: {
            user_id: userId,
            meeting_id: meetingId
        }
    });

    return response.data;
};

export const postComment = async (meetingId, userId, comment, score, token) => {
    const response = await httpClient.post(`/meeting/newcomment`, {
            user_id: userId,
            meeting_id: meetingId,
            comment: comment,
            score: score,
            status: "n"
        },
        {
            headers: {
                Authorization: `Bearer ${token}`
            }
        }
    );

    return response.data;
};