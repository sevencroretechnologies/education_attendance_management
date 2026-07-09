import CampusScope from '../../components/CampusScope'
import CrudPage from '../../components/CrudPage'
import statusBadge from '../../components/statusBadge'

export default function InstitutionAcademicYears() {
  return (
    <CampusScope>
      {(campusId) => (
        <CrudPage
          title="Academic Year"
          endpoint="/institution/academic-years"
          scope={{ campus_id: campusId }}
          columns={[
            { key: 'name', label: 'Name' },
            { key: 'start_date', label: 'Start' },
            { key: 'end_date', label: 'End' },
            { key: 'is_current', label: 'Current', render: (r) => (r.is_current ? 'Yes' : 'No') },
            { key: 'status', label: 'Status', render: statusBadge },
          ]}
          fields={[
            { name: 'name', label: 'Name (e.g. 2025-2026)', required: true },
            { name: 'start_date', label: 'Start Date', type: 'date', required: true },
            { name: 'end_date', label: 'End Date', type: 'date', required: true },
            { name: 'is_current', label: 'Set as current', type: 'checkbox' },
          ]}
        />
      )}
    </CampusScope>
  )
}
