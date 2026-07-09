import { useEffect, useState } from 'react'
import useOptions from '../hooks/useOptions'

/**
 * Campus picker for institution-admin screens. Institution admins manage every
 * campus in their institution, so each academic module is scoped to a chosen
 * campus. Renders a selector and invokes `children(campusId)` once a campus is
 * picked (auto-selecting the first campus).
 */
export default function CampusScope({ children }) {
  const campuses = useOptions('/institution/campuses')
  const [campusId, setCampusId] = useState('')

  useEffect(() => {
    if (!campusId && campuses.length) setCampusId(String(campuses[0].value))
  }, [campuses, campusId])

  return (
    <div>
      <div className="toolbar">
        <label style={{ marginRight: 8 }}>Campus:</label>
        <select className="input" value={campusId} onChange={(e) => setCampusId(e.target.value)}>
          <option value="">Select campus...</option>
          {campuses.map((o) => (
            <option key={o.value} value={o.value}>
              {o.label}
            </option>
          ))}
        </select>
      </div>
      {campusId ? (
        children(Number(campusId))
      ) : (
        <p className="muted">
          {campuses.length ? 'Select a campus to manage its data.' : 'Create a campus first.'}
        </p>
      )}
    </div>
  )
}
