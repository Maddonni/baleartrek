import { ImSpinner2 } from "react-icons/im";
import "./Spinner.css";

export default function Spinner() {
  return (
    <div className="spinner">
      <ImSpinner2 className="spinning" size={60} />
    </div>
  );
}
