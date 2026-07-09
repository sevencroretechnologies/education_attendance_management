import CampusScope from '../../components/CampusScope'
import CrudPage from '../../components/CrudPage'
import statusBadge from '../../components/statusBadge'
import useOptions from '../../hooks/useOptions'

function Body({ campusId }) {
  const params = { 'filter[campus_id]': campusId }
  const faculty = useOptions('/institution/faculty', (r) => `${r.name} (${r.employee_code})`, params)
  const subjects = useOptions('/institution/subjects', (r) => `${r.name} (${r.code})`, params)
  const sections = useOptions('/institution/sections', (r) => r.name, params)
  const years = useOptions('/institution/academic-years', 'name', params)

  return (
    <CrudPage
      title="Faculty Allocation"
      endpoint="/institution/faculty-allocations"
      scope={{ campus_id: campusId }}
      columns={[
        { key: 'faculty', label: 'Faculty', render: (r) => r.faculty?.name },
        { key: 'subject', label: 'Subject', render: (r) => r.subject?.name },
        { key: 'section', label: 'Section', render: (r) => r.section?.name },
        { key: 'academic_year', label: 'Year', render: (r) => r.academic_year?.name },
        { key: 'status', label: 'Status', render: statusBadge },
      ]}
      fields={[
        { name: 'faculty_id', label: 'Faculty', type: 'select', options: faculty, required: true },
        { name: 'subject_id', label: 'Subject', type: 'select', options: subjects, required: true },
        { name: 'section_id', label: 'Section', type: 'select', options: sections, required: true },
        { name: 'academic_year_id', label: 'Academic Year', type: 'select', options: years, required: true },
      ]}
    />
  )
}

export default function InstitutionFacultyAllocations() {
  return <CampusScope>{(campusId) => <Body campusId={campusId} />}</CampusScope>
}
