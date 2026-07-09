import useApi from '../../hooks/useApi'
import StatCard from '../../components/StatCard'
import Loading from '../../components/Loading'

export default function InstitutionDashboard() {
  const { data, loading, error } = useApi('/institution/dashboard')

  if (loading) return <Loading />
  if (error) return <div className="alert alert--error">{error}</div>

  return (
    <div>
      <h1>{data.institution.name} Dashboard</h1>
      <div className="stat-grid">
        <StatCard label="Campuses" value={data.campus_count} />
        <StatCard label="Active Campuses" value={data.active_campus_count} />
        <StatCard label="Faculty" value={data.faculty_count} />
        <StatCard label="Students" value={data.student_count} />
      </div>

      <h2>Attendance Summary</h2>
      <div className="stat-grid">
        <StatCard label="Present" value={data.attendance_summary.present} />
        <StatCard label="Absent" value={data.attendance_summary.absent} />
        <StatCard label="Late" value={data.attendance_summary.late} />
        <StatCard label="Excused" value={data.attendance_summary.excused} />
      </div>

      <h2>Campuses</h2>
      <div className="table-wrap">
        <table className="table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Faculty</th>
              <th>Students</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            {data.campuses.map((c) => (
              <tr key={c.id}>
                <td>{c.name}</td>
                <td>{c.faculties_count}</td>
                <td>{c.students_count}</td>
                <td>{c.status ? 'Active' : 'Inactive'}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}
