import CrudPage from '../../components/CrudPage'
import statusBadge from '../../components/statusBadge'
import useOptions from '../../hooks/useOptions'

export default function Students() {
  const sections = useOptions('/campus/sections', (r) => r.name)

  return (
    <CrudPage
      title="Student"
      endpoint="/campus/students"
      columns={[
        { key: 'roll_number', label: 'Roll No' },
        { key: 'name', label: 'Name' },
        { key: 'email', label: 'Email' },
        { key: 'section', label: 'Section', render: (r) => r.section?.name },
        { key: 'status', label: 'Status', render: statusBadge },
      ]}
      fields={[
        { name: 'name', label: 'Name', required: true },
        { name: 'email', label: 'Email', type: 'email', required: true },
        { name: 'password', label: 'Password (leave blank to keep)', type: 'password' },
        { name: 'section_id', label: 'Section', type: 'select', options: sections, required: true },
        { name: 'roll_number', label: 'Roll Number', required: true },
        { name: 'admission_number', label: 'Admission Number' },
        { name: 'guardian_name', label: 'Guardian Name' },
        { name: 'phone', label: 'Phone' },
      ]}
    />
  )
}
