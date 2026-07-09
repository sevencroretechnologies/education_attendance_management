import CrudPage from '../../components/CrudPage'
import statusBadge from '../../components/statusBadge'
import useOptions from '../../hooks/useOptions'

export default function Subjects() {
  const departments = useOptions('/campus/departments')
  const semesters = useOptions('/campus/semesters', (r) => r.name)

  return (
    <CrudPage
      title="Subject"
      endpoint="/campus/subjects"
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
