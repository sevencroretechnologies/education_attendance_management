import { useCallback, useEffect, useState } from 'react'
import client, { parseError } from '../api/client'
import { useToast } from '../context/ToastContext'
import Loading from './Loading'
import Modal from './Modal'

/**
 * Generic CRUD screen.
 *
 * props:
 *  - title:    heading + singular label
 *  - endpoint: resource base path (e.g. '/campus/departments')
 *  - columns:  [{ key, label, render? }]
 *  - fields:   [{ name, label, type, options?, required?, showOnEdit? }]
 *  - canCreate/canEdit/canDelete/canToggle: booleans (default true)
 *  - scope:    key/value pairs applied both as list filters (`filter[key]`) and
 *              merged into every create/update payload (e.g. { campus_id }).
 *
 * Field names may use dot notation (e.g. `admin.email`) to build a nested
 * request payload (`{ admin: { email } }`).
 */
function buildPayload(form, fields, scope) {
  const passwordFields = new Set(fields.filter((f) => f.type === 'password').map((f) => f.name))
  const payload = {}
  const setPath = (obj, path, value) => {
    const parts = path.split('.')
    let node = obj
    parts.forEach((part, i) => {
      if (i === parts.length - 1) node[part] = value
      else node = node[part] ??= {}
    })
  }
  Object.entries(form).forEach(([key, value]) => {
    // Skip empty password fields so unchanged passwords aren't submitted.
    if (passwordFields.has(key) && (value === '' || value == null)) return
    setPath(payload, key, value)
  })
  return { ...payload, ...scope }
}

export default function CrudPage({
  title,
  endpoint,
  columns,
  fields = [],
  scope = {},
  canCreate = true,
  canEdit = true,
  canDelete = true,
  canToggle = true,
}) {
  const toast = useToast()
  const [items, setItems] = useState([])
  const [meta, setMeta] = useState({ current_page: 1, last_page: 1, total: 0 })
  const [page, setPage] = useState(1)
  const [search, setSearch] = useState('')
  const [loading, setLoading] = useState(true)
  const [modalOpen, setModalOpen] = useState(false)
  const [editing, setEditing] = useState(null)
  const [form, setForm] = useState({})
  const [formErrors, setFormErrors] = useState({})
  const [saving, setSaving] = useState(false)

  const scopeKey = JSON.stringify(scope)

  const load = useCallback(async () => {
    setLoading(true)
    try {
      const filterParams = Object.fromEntries(
        Object.entries(scope).map(([k, v]) => [`filter[${k}]`, v]),
      )
      const { data } = await client.get(endpoint, {
        params: { page, search, per_page: 10, ...filterParams },
      })
      setItems(data.data.items || [])
      setMeta(data.data.meta || { current_page: 1, last_page: 1, total: 0 })
    } catch (err) {
      toast.error(parseError(err).message)
    } finally {
      setLoading(false)
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [endpoint, page, search, toast, scopeKey])

  useEffect(() => {
    load()
  }, [load])

  const openCreate = () => {
    setEditing(null)
    setForm(Object.fromEntries(fields.map((f) => [f.name, f.type === 'checkbox' ? true : ''])))
    setFormErrors({})
    setModalOpen(true)
  }

  const openEdit = (row) => {
    setEditing(row)
    setForm(Object.fromEntries(fields.map((f) => [f.name, row[f.name] ?? ''])))
    setFormErrors({})
    setModalOpen(true)
  }

  const submit = async (e) => {
    e.preventDefault()
    setSaving(true)
    setFormErrors({})
    try {
      const payload = buildPayload(form, fields, scope)
      if (editing) {
        await client.put(`${endpoint}/${editing.id}`, payload)
        toast.success(`${title} updated successfully.`)
      } else {
        await client.post(endpoint, payload)
        toast.success(`${title} created successfully.`)
      }
      setModalOpen(false)
      load()
    } catch (err) {
      const { message, errors } = parseError(err)
      setFormErrors(errors)
      toast.error(message)
    } finally {
      setSaving(false)
    }
  }

  const remove = async (row) => {
    if (!window.confirm(`Delete this ${title.toLowerCase()}?`)) return
    try {
      await client.delete(`${endpoint}/${row.id}`)
      toast.success(`${title} deleted.`)
      load()
    } catch (err) {
      toast.error(parseError(err).message)
    }
  }

  const toggle = async (row) => {
    const action = row.status ? 'deactivate' : 'activate'
    try {
      await client.patch(`${endpoint}/${row.id}/${action}`)
      toast.success(`${title} ${action}d.`)
      load()
    } catch (err) {
      toast.error(parseError(err).message)
    }
  }

  const editableFields = fields.filter((f) => !editing || f.showOnEdit !== false)

  return (
    <div>
      <div className="page-header">
        <h1>{title}</h1>
        {canCreate && (
          <button className="btn btn--primary" onClick={openCreate}>
            + New {title}
          </button>
        )}
      </div>

      <div className="toolbar">
        <input
          className="input"
          placeholder="Search..."
          value={search}
          onChange={(e) => {
            setPage(1)
            setSearch(e.target.value)
          }}
        />
      </div>

      {loading ? (
        <Loading />
      ) : (
        <div className="table-wrap">
          <table className="table">
            <thead>
              <tr>
                {columns.map((c) => (
                  <th key={c.key}>{c.label}</th>
                ))}
                <th className="table__actions">Actions</th>
              </tr>
            </thead>
            <tbody>
              {items.length === 0 && (
                <tr>
                  <td colSpan={columns.length + 1} className="table__empty">
                    No records found.
                  </td>
                </tr>
              )}
              {items.map((row) => (
                <tr key={row.id}>
                  {columns.map((c) => (
                    <td key={c.key}>{c.render ? c.render(row) : row[c.key]}</td>
                  ))}
                  <td className="table__actions">
                    {canEdit && (
                      <button className="btn btn--sm" onClick={() => openEdit(row)}>
                        Edit
                      </button>
                    )}
                    {canToggle && 'status' in row && (
                      <button className="btn btn--sm" onClick={() => toggle(row)}>
                        {row.status ? 'Deactivate' : 'Activate'}
                      </button>
                    )}
                    {canDelete && (
                      <button className="btn btn--sm btn--danger" onClick={() => remove(row)}>
                        Delete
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

      {modalOpen && (
        <Modal
          title={`${editing ? 'Edit' : 'New'} ${title}`}
          onClose={() => setModalOpen(false)}
          footer={
            <>
              <button className="btn btn--ghost" onClick={() => setModalOpen(false)}>
                Cancel
              </button>
              <button className="btn btn--primary" form="crud-form" disabled={saving}>
                {saving ? 'Saving...' : 'Save'}
              </button>
            </>
          }
        >
          <form id="crud-form" onSubmit={submit} className="form">
            {editableFields.map((f) => (
              <div key={f.name} className="form-group">
                <label>{f.label}</label>
                {f.type === 'select' ? (
                  <select
                    className="input"
                    value={form[f.name] ?? ''}
                    onChange={(e) => setForm({ ...form, [f.name]: e.target.value })}
                    required={f.required}
                  >
                    <option value="">Select...</option>
                    {(f.options || []).map((o) => (
                      <option key={o.value} value={o.value}>
                        {o.label}
                      </option>
                    ))}
                  </select>
                ) : f.type === 'checkbox' ? (
                  <input
                    type="checkbox"
                    checked={!!form[f.name]}
                    onChange={(e) => setForm({ ...form, [f.name]: e.target.checked })}
                  />
                ) : (
                  <input
                    className="input"
                    type={f.type || 'text'}
                    value={form[f.name] ?? ''}
                    onChange={(e) => setForm({ ...form, [f.name]: e.target.value })}
                    required={f.required}
                  />
                )}
                {formErrors[f.name] && <span className="field-error">{formErrors[f.name][0]}</span>}
              </div>
            ))}
          </form>
        </Modal>
      )}
    </div>
  )
}
