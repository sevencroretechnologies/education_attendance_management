import useApi from '../../hooks/useApi'
import StatCard from '../../components/StatCard'
import Loading from '../../components/Loading'

export default function StudentDashboard() {
  const { data, loading, error } = useApi('/student/dashboard')

  if (loading) return <Loading />
  if (error) return <div className="alert alert--error">{error}</div>

  return (
    <div>
      <h1>Student Dashboard</h1>
      <div className="stat-grid">
        <StatCard label="Attendance %" value={`${data.attendance_percentage}%`} />
        <StatCard label="Total Sessions" value={data.total_sessions} />
        <StatCard label="Attended" value={data.attended_sessions} />
        <StatCard label="Section" value={data.section || '-'} />
      </div>

      <h2>Attendance Breakdown</h2>
      <div className="stat-grid">
        <StatCard label="Present" value={data.summary.present} />
        <StatCard label="Absent" value={data.summary.absent} />
        <StatCard label="Late" value={data.summary.late} />
        <StatCard label="Excused" value={data.summary.excused} />
      </div>
    </div>
  )
}
