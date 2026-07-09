import CrudPage from '../../components/CrudPage'
import statusBadge from '../../components/statusBadge'
import useOptions from '../../hooks/useOptions'

export default function FacultyAllocations() {
  const faculty = useOptions('/campus/faculty', (r) => `${r.name} (${r.employee_code})`)
  const subjects = useOptions('/campus/subjects', (r) => `${r.name} (${r.code})`)
  const sections = useOptions('/campus/sections', (r) => r.name)
  const years = useOptions('/campus/academic-years')

  return (
    <CrudPage
      title="Faculty Allocation"
      endpoint="/campus/faculty-allocations"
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
