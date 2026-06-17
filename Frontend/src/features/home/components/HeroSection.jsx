export default function HeroSection() {
    return (
        <div className="position-relative overflow-hidden" style={{ height: "75vh" }}>
            <img 
                src="/images/fondo.jpg" 
                className="w-100 h-100 object-fit-cover position-absolute top-0 start-0"
                alt="BalearTrek"
            />
            <div 
                className="position-absolute top-0 start-0 w-100 h-100 bg-dark"
                style={{ opacity: 0.5 }}
            ></div>
            <div className="position-relative d-flex flex-column justify-content-center align-items-center text-white text-center h-100">
                <h1 className="display-1 fw-bold">BalearTrek</h1>
                <h6 className="fs-4">El sitio más completo de Excursiones en Islas Baleares</h6>
            </div>
        </div>
    )
}
