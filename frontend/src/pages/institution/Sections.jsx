import CampusScope from '../../components/CampusScope'
import CrudPage from '../../components/CrudPage'
import statusBadge from '../../components/statusBadge'
import useOptions from '../../hooks/useOptions'

function Body({ campusId }) {
  const semesters = useOptions('/institution/semesters', (r) => r.name, { 'filter[campus_id]': campusId })

  return (
    <CrudPage
      title="Section"
      endpoint="/institution/sections"
      scope={{ campus_id: campusId }}
      columns={[
        { key: 'name', label: 'Name' },
        { key: 'semester', label: 'Semester', render: (r) => r.semester?.name },
        { key: 'capacity', label: 'Capacity' },
        { key: 'students_count', label: 'Students' },
        { key: 'status', label: 'Status', render: statusBadge },
      ]}
      fields={[
        { name: 'semester_id', label: 'Semester', type: 'select', options: semesters, required: true },
        { name: 'name', label: 'Name', required: true },
        { name: 'capacity', label: 'Capacity', type: 'number' },
      ]}
    />
  )
}

export default function InstitutionSections() {
  return <CampusScope>{(campusId) => <Body campusId={campusId} />}</CampusScope>
}
