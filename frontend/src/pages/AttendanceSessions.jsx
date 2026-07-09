import { useCallback, useEffect, useState } from 'react'
import client, { parseError } from '../api/client'
import { useToast } from '../context/ToastContext'
import Loading from '../components/Loading'
import Modal from '../components/Modal'
import useOptions from '../hooks/useOptions'

const STATUSES = ['present', 'absent', 'late', 'excused']

/**
 * Attendance sessions list with create + a marking grid. Works for both the
 * campus admin (`/campus/...`) and faculty (`/faculty/...`) portals.
 * `allocationsEndpoint` differs per role (campus lists all; faculty lists own).
 */
export default function AttendanceSessions({ base, allocationsEndpoint, scope = {} }) {
  const toast = useToast()
  const scopeKey = JSON.stringify(scope)
  const filterParams = Object.fromEntries(Object.entries(scope).map(([k, v]) => [`filter[${k}]`, v]))
  const [items, setItems] = useState([])
  const [meta, setMeta] = useState({ current_page: 1, last_page: 1, total: 0 })
  const [page, setPage] = useState(1)
  const [loading, setLoading] = useState(true)

  const [createOpen, setCreateOpen] = useState(false)
  const [form, setForm] = useState({})
  const [formErrors, setFormErrors] = useState({})

  const [marking, setMarking] = useState(null) // { session, roster }
  const [savingMark, setSavingMark] = useState(false)

  const allocations = useOptions(
    allocationsEndpoint,
    (r) => `${r.subject?.name || 'Subject'} — ${r.section?.name || 'Section'}`,
    Object.keys(filterParams).length ? filterParams : null,
  )

  const load = useCallback(async () => {
    setLoading(true)
    try {
      const { data } = await client.get(`${base}/attendance-sessions`, {
        params: { page, per_page: 10, ...filterParams },
      })
      setItems(data.data.items || [])
      setMeta(data.data.meta || { current_page: 1, last_page: 1, total: 0 })
    } catch (err) {
      toast.error(parseError(err).message)
    } finally {
      setLoading(false)
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [base, page, toast, scopeKey])

  useEffect(() => {
    load()
  }, [load])

  const openCreate = () => {
    setForm({ faculty_allocation_id: '', session_date: new Date().toISOString().slice(0, 10), topic: '' })
    setFormErrors({})
    setCreateOpen(true)
  }

  const submitCreate = async (e) => {
    e.preventDefault()
    try {
      await client.post(`${base}/attendance-sessions`, { ...form, ...scope })
      toast.success('Session created.')
      setCreateOpen(false)
      load()
    } catch (err) {
      const { message, errors } = parseError(err)
      setFormErrors(errors)
      toast.error(message)
    }
  }

  const openMark = async (row) => {
    try {
      const { data } = await client.get(`${base}/attendance-sessions/${row.id}`)
      const roster = data.data.roster.map((r) => ({ ...r, status: r.status || 'present' }))
      setMarking({ session: data.data.session, roster })
    } catch (err) {
      toast.error(parseError(err).message)
    }
  }

  const setRosterStatus = (studentId, status) => {
    setMarking((m) => ({
      ...m,
      roster: m.roster.map((r) => (r.student_id === studentId ? { ...r, status } : r)),
    }))
  }

  const submitMark = async () => {
    setSavingMark(true)
    try {
      await client.post(`${base}/attendance-sessions/${marking.session.id}/mark`, {
        records: marking.roster.map((r) => ({ student_id: r.student_id, status: r.status })),
      })
      toast.success('Attendance marked.')
      setMarking(null)
      load()
    } catch (err) {
      toast.error(parseError(err).message)
    } finally {
      setSavingMark(false)
    }
  }

  const closeSession = async (row) => {
    try {
      await client.patch(`${base}/attendance-sessions/${row.id}/close`)
      toast.success('Session closed.')
      load()
    } catch (err) {
      toast.error(parseError(err).message)
    }
  }

  return (
    <div>
      <div className="page-header">
        <h1>Attendance Sessions</h1>
        <button className="btn btn--primary" onClick={openCreate}>
          + New Session
        </button>
      </div>

      {loading ? (
        <Loading />
      ) : (
        <div className="table-wrap">
          <table className="table">
            <thead>
              <tr>
                <th>Date</th>
                <th>Subject</th>
                <th>Section</th>
                <th>Topic</th>
                <th>Status</th>
                <th>Marked</th>
                <th className="table__actions">Actions</th>
              </tr>
            </thead>
            <tbody>
              {items.length === 0 && (
                <tr>
                  <td colSpan={7} className="table__empty">
                    No sessions found.
                  </td>
                </tr>
              )}
              {items.map((row) => (
                <tr key={row.id}>
                  <td>{row.session_date}</td>
                  <td>{row.allocation?.subject?.name}</td>
                  <td>{row.allocation?.section?.name}</td>
                  <td>{row.topic || '-'}</td>
                  <td>{row.status}</td>
                  <td>{row.records_count ?? 0}</td>
                  <td className="table__actions">
                    <button className="btn btn--sm" onClick={() => openMark(row)}>
                      Mark
                    </button>
                    {row.status !== 'closed' && (
                      <button className="btn btn--sm" onClick={() => closeSession(row)}>
                        Close
                      </button>
                    )}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}

      <div className="pagination">
        <button className="btn btn--sm" disabled={page <= 1} onClick={() => setPage((p) => p - 1)}>
          Prev
        </button>
        <span>
          Page {meta.current_page} of {meta.last_page} ({meta.total} total)
        </span>
        <button
          className="btn btn--sm"
          disabled={page >= meta.last_page}
          onClick={() => setPage((p) => p + 1)}
        >
          Next
        </button>
      </div>

      {createOpen && (
        <Modal
          title="New Attendance Session"
          onClose={() => setCreateOpen(false)}
          footer={
            <>
              <button className="btn btn--ghost" onClick={() => setCreateOpen(false)}>
                Cancel
              </button>
              <button className="btn btn--primary" form="session-form">
                Save
              </button>
            </>
          }
        >
          <form id="session-form" onSubmit={submitCreate} className="form">
            <div className="form-group">
              <label>Allocation</label>
              <select
                className="input"
                value={form.faculty_allocation_id}
                onChange={(e) => setForm({ ...form, faculty_allocation_id: e.target.value })}
                required
              >
                <option value="">Select...</option>
                {allocations.map((o) => (
                  <option key={o.value} value={o.value}>
                    {o.label}
                  </option>
                ))}
              </select>
              {formErrors.faculty_allocation_id && (
                <span className="field-error">{formErrors.faculty_allocation_id[0]}</span>
              )}
            </div>
            <div className="form-group">
              <label>Date</label>
              <input
                className="input"
                type="date"
                value={form.session_date}
                onChange={(e) => setForm({ ...form, session_date: e.target.value })}
                required
              />
            </div>
            <div className="form-group">
              <label>Topic</label>
              <input
                className="input"
                value={form.topic}
                onChange={(e) => setForm({ ...form, topic: e.target.value })}
              />
            </div>
          </form>
        </Modal>
      )}

      {marking && (
        <Modal
          title={`Mark Attendance — ${marking.session.session_date}`}
          onClose={() => setMarking(null)}
          footer={
            <>
              <button className="btn btn--ghost" onClick={() => setMarking(null)}>
                Cancel
              </button>
              <button className="btn btn--primary" disabled={savingMark} onClick={submitMark}>
                {savingMark ? 'Saving...' : 'Save Attendance'}
              </button>
            </>
          }
        >
          {marking.roster.length === 0 ? (
            <p>No students in this section.</p>
          ) : (
            <table className="table">
              <thead>
                <tr>
                  <th>Roll</th>
                  <th>Name</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                {marking.roster.map((r) => (
                  <tr key={r.student_id}>
                    <td>{r.roll_number}</td>
                    <td>{r.name}</td>
                    <td>
                      <select
                        className="input"
                        value={r.status}
                        onChange={(e) => setRosterStatus(r.student_id, e.target.value)}
                      >
                        {STATUSES.map((s) => (
                          <option key={s} value={s}>
                            {s}
                          </option>
                        ))}
                      </select>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          )}
        </Modal>
      )}
    </div>
  )
}
