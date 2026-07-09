import { useEffect, useState } from 'react'
import client, { parseError } from '../../api/client'
import Loading from '../../components/Loading'
import useApi from '../../hooks/useApi'

export default function MyAttendance() {
  const pct = useApi('/student/attendance-percentage')
  const [records, setRecords] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)

  useEffect(() => {
    client
      .get('/student/attendance', { params: { per_page: 50 } })
      .then(({ data }) => setRecords(data.data.items || []))
      .catch((err) => setError(parseError(err).message))
      .finally(() => setLoading(false))
  }, [])

  if (loading || pct.loading) return <Loading />

  return (
    <div>
      <h1>My Attendance</h1>
      {pct.data && (
        <div className="alert">
          Overall attendance: <strong>{pct.data.attendance_percentage}%</strong> (
          {pct.data.attended_sessions}/{pct.data.total_sessions} sessions)
        </div>
      )}
      {error && <div className="alert alert--error">{error}</div>}
      <div className="table-wrap">
        <table className="table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Subject</th>
              <th>Status</th>
              <th>Remarks</th>
            </tr>
          </thead>
          <tbody>
            {records.length === 0 && (
              <tr>
                <td colSpan={4} className="table__empty">
                  No attendance records.
                </td>
              </tr>
            )}
            {records.map((r) => (
              <tr key={r.id}>
                <td>{r.session?.session_date}</td>
                <td>{r.session?.allocation?.subject?.name}</td>
                <td>{r.status}</td>
                <td>{r.remarks || '-'}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}
