import React from "react";

export default function MeetingsInfo({ meetings }) {
  if (!meetings || meetings.length === 0) {
    return (
      <div className="container mb-4">
        <div className="alert alert-info">
          No hay reuniones registradas.
        </div>
      </div>
    );
  }

  return (
    <div className="container mb-5">
      <div className="card shadow-sm">
        <div className="card-header bg-dark text-white">
          <h5 className="mb-0">Reuniones</h5>
        </div>

        <div className="card-body p-0">
          <div className="table-responsive">
            <table className="table table-striped table-hover mb-0">
              <thead className="table-light">
                <tr>
                  <th>ID</th>
                  <th>Inicio</th>
                  <th>Fin</th>
                  <th>Día</th>
                  <th>Score</th>
                </tr>
              </thead>
              <tbody>
                {meetings.map((meeting) => (
                  <tr key={meeting.id}>
                    <td>{meeting.id}</td>
                    <td>{meeting.appDateIni}</td>
                    <td>{meeting.appDateEnd}</td>
                    <td>{meeting.day}</td>
                    <td>
                      {meeting.totalScore} / {meeting.countScore}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  );
}