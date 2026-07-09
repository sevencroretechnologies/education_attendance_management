import useApi from '../../hooks/useApi'
import Loading from '../../components/Loading'

export default function FacultySubjects() {
  const { data, loading, error } = useApi('/faculty/subjects')

  if (loading) return <Loading />
  if (error) return <div className="alert alert--error">{error}</div>

  return (
    <div>
      <h1>My Subjects</h1>
      <div className="table-wrap">
        <table className="table">
          <thead>
            <tr>
              <th>Subject</th>
              <th>Section</th>
              <th>Academic Year</th>
            </tr>
          </thead>
          <tbody>
            {data.length === 0 && (
              <tr>
                <td colSpan={3} className="table__empty">
                  No subjects assigned.
                </td>
              </tr>
            )}
            {data.map((a) => (
              <tr key={a.id}>
                <td>{a.subject?.name}</td>
                <td>{a.section?.name}</td>
                <td>{a.academic_year?.name}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}
