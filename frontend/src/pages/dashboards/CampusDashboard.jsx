import useApi from '../../hooks/useApi'
import StatCard from '../../components/StatCard'
import Loading from '../../components/Loading'

export default function CampusDashboard() {
  const { data, loading, error } = useApi('/campus/dashboard')

  if (loading) return <Loading />
  if (error) return <div className="alert alert--error">{error}</div>

  return (
    <div>
      <h1>Campus Dashboard</h1>
      <div className="stat-grid">
        <StatCard label="Faculty" value={data.faculty_count} />
        <StatCard label="Students" value={data.student_count} />
        <StatCard label="Departments" value={data.department_count} />
        <StatCard label="Classes" value={data.class_count} />
        <StatCard label="Subjects" value={data.subject_count} />
        <StatCard label="Today's Sessions" value={data.today_sessions_count} />
      </div>

      <h2>Today's Attendance</h2>
      <div className="stat-grid">
        <StatCard label="Present" value={data.today_attendance.present} />
        <StatCard label="Absent" value={data.today_attendance.absent} />
        <StatCard label="Late" value={data.today_attendance.late} />
        <StatCard label="Excused" value={data.today_attendance.excused} />
      </div>

      <h2>Recent Sessions</h2>
      <div className="table-wrap">
        <table className="table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Subject</th>
              <th>Section</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            {data.recent_sessions.map((s) => (
              <tr key={s.id}>
                <td>{s.session_date}</td>
                <td>{s.subject}</td>
                <td>{s.section}</td>
                <td>{s.status}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}
