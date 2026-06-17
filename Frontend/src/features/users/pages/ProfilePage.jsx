import { useEffect, useState } from "react";
import { getUser } from "../usersApi";
import Spinner from "../../../components/spinner/Spinner"
import UserInfo from "../components/UserInfo"
import MeetingInfo from "../components/MeetingInfo"
import CommentInfo from "../components/CommentInfo"

export default function ProfilePage() {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(false);
    const token = localStorage.getItem("authToken");
    const myUser = JSON.parse(localStorage.getItem("authUser"));

    useEffect(() => {
        setLoading(true);
        const fetchUser = async () => {
            try {
                const data = await getUser(myUser.id, token);
                setUser(data);
            } catch (error) {
                console.error("Error loading User", error);
            } finally {
                setLoading(false);
            }
        };
        fetchUser();
    },[] );

    if (loading || !user) return <Spinner />;

    console.log(user)
    
    return (
        <>
            <section className="container py-5 mt-5">
            <h2 className="text-center ">Perfil de usuario</h2>
                <p className="text-center">Aquí podrás ver y editar tu información personal.</p>
                <UserInfo user={user} />
                <MeetingInfo meetings={user.meetings} />
                <CommentInfo comments={user.comments} />
            </section>
        </>
    )
}