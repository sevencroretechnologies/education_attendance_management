import useApi from '../../hooks/useApi'
import Loading from '../../components/Loading'

export default function AcademicInfo() {
  const { data, loading, error } = useApi('/student/academic-info')

  if (loading) return <Loading />
  if (error) return <div className="alert alert--error">{error}</div>

  const rows = [
    ['Roll Number', data.roll_number],
    ['Admission Number', data.admission_number || '-'],
    ['Section', data.section || '-'],
    ['Semester', data.semester || '-'],
    ['Department', data.department || '-'],
    ['Academic Year', data.academic_year || '-'],
  ]

  return (
    <div>
      <h1>Academic Information</h1>
      <div className="table-wrap">
        <table className="table">
          <tbody>
            {rows.map(([label, value]) => (
              <tr key={label}>
                <th style={{ width: '40%' }}>{label}</th>
                <td>{value}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}
