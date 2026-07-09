import useApi from '../../hooks/useApi'
import StatCard from '../../components/StatCard'
import Loading from '../../components/Loading'

export default function SuperAdminDashboard() {
  const { data, loading, error } = useApi('/super-admin/dashboard')

  if (loading) return <Loading />
  if (error) return <div className="alert alert--error">{error}</div>

  return (
    <div>
      <h1>Super Admin Dashboard</h1>
      <div className="stat-grid">
        <StatCard label="Total Institutions" value={data.total_institutions} />
        <StatCard label="Active Institutions" value={data.active_institutions} />
        <StatCard label="Inactive Institutions" value={data.inactive_institutions} />
        <StatCard label="Institution Types" value={data.total_institution_types} />
      </div>

      <h2>Institution Types</h2>
      <div className="table-wrap">
        <table className="table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Institutions</th>
            </tr>
          </thead>
          <tbody>
            {data.institution_types.map((t) => (
              <tr key={t.id}>
                <td>{t.name}</td>
                <td>{t.institutions_count}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      <h2>Recent Institutions</h2>
      <div className="table-wrap">
        <table className="table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            {data.recent_institutions.map((i) => (
              <tr key={i.id}>
                <td>{i.name}</td>
                <td>{i.status ? 'Active' : 'Inactive'}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}
