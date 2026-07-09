import CampusScope from '../../components/CampusScope'
import CrudPage from '../../components/CrudPage'
import statusBadge from '../../components/statusBadge'
import useOptions from '../../hooks/useOptions'

function Body({ campusId }) {
  const params = { 'filter[campus_id]': campusId }
  const departments = useOptions('/institution/departments', 'name', params)
  const semesters = useOptions('/institution/semesters', (r) => r.name, params)

  return (
    <CrudPage
      title="Subject"
      endpoint="/institution/subjects"
      scope={{ campus_id: campusId }}
      columns={[
        { key: 'name', label: 'Name' },
        { key: 'code', label: 'Code' },
        { key: 'credits', label: 'Credits' },
        { key: 'department', label: 'Department', render: (r) => r.department?.name },
        { key: 'semester', label: 'Semester', render: (r) => r.semester?.name },
        { key: 'status', label: 'Status', render: statusBadge },
      ]}
      fields={[
        { name: 'department_id', label: 'Department', type: 'select', options: departments, required: true },
        { name: 'semester_id', label: 'Semester', type: 'select', options: semesters, required: true },
        { name: 'name', label: 'Name', required: true },
        { name: 'code', label: 'Code', required: true },
        { name: 'credits', label: 'Credits', type: 'number' },
      ]}
    />
  )
}

export default function InstitutionSubjects() {
  return <CampusScope>{(campusId) => <Body campusId={campusId} />}</CampusScope>
}
