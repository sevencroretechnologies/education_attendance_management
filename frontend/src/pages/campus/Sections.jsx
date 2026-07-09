import CrudPage from '../../components/CrudPage'
import statusBadge from '../../components/statusBadge'
import useOptions from '../../hooks/useOptions'

export default function Sections() {
  const semesters = useOptions('/campus/semesters', (r) => r.name)

  return (
    <CrudPage
      title="Section"
      endpoint="/campus/sections"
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
