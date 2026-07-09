import useApi from '../../hooks/useApi'
import StatCard from '../../components/StatCard'
import Loading from '../../components/Loading'

export default function FacultyDashboard() {
  const { data, loading, error } = useApi('/faculty/dashboard')

  if (loading) return <Loading />
  if (error) return <div className="alert alert--error">{error}</div>

  return (
    <div>
      <h1>Faculty Dashboard</h1>
      <div className="stat-grid">
        <StatCard label="Assigned Subjects" value={data.assigned_subjects_count} />
        <StatCard label="Today's Classes" value={data.today_classes} />
        <StatCard label="Attendance Pending" value={data.attendance_pending} />
      </div>

      <h2>Assigned Subjects</h2>
      <div className="table-wrap">
        <table className="table">
          <thead>
            <tr>
              <th>Subject</th>
              <th>Section</th>
            </tr>
          </thead>
          <tbody>
            {data.assigned_subjects.map((a) => (
              <tr key={a.allocation_id}>
                <td>{a.subject}</td>
                <td>{a.section}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}
