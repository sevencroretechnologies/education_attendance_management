import CampusScope from '../../components/CampusScope'
import CrudPage from '../../components/CrudPage'
import statusBadge from '../../components/statusBadge'
import useOptions from '../../hooks/useOptions'

function Body({ campusId }) {
  const params = { 'filter[campus_id]': campusId }
  const departments = useOptions('/institution/departments', 'name', params)
  const years = useOptions('/institution/academic-years', 'name', params)

  return (
    <CrudPage
      title="Semester"
      endpoint="/institution/semesters"
      scope={{ campus_id: campusId }}
      columns={[
        { key: 'name', label: 'Name' },
        { key: 'number', label: 'Number' },
        { key: 'department', label: 'Department', render: (r) => r.department?.name },
        { key: 'academic_year', label: 'Academic Year', render: (r) => r.academic_year?.name },
        { key: 'status', label: 'Status', render: statusBadge },
      ]}
      fields={[
        { name: 'department_id', label: 'Department', type: 'select', options: departments, required: true },
        { name: 'academic_year_id', label: 'Academic Year', type: 'select', options: years, required: true },
        { name: 'name', label: 'Name', required: true },
        { name: 'number', label: 'Number', type: 'number', required: true },
      ]}
    />
  )
}

export default function InstitutionSemesters() {
  return <CampusScope>{(campusId) => <Body campusId={campusId} />}</CampusScope>
}
