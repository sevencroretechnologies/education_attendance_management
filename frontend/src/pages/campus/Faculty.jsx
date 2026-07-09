import CrudPage from '../../components/CrudPage'
import statusBadge from '../../components/statusBadge'
import useOptions from '../../hooks/useOptions'

export default function Faculty() {
  const departments = useOptions('/campus/departments')

  return (
    <CrudPage
      title="Faculty"
      endpoint="/campus/faculty"
      columns={[
        { key: 'employee_code', label: 'Emp Code' },
        { key: 'name', label: 'Name' },
        { key: 'email', label: 'Email' },
        { key: 'department', label: 'Department', render: (r) => r.department?.name },
        { key: 'designation', label: 'Designation' },
        { key: 'status', label: 'Status', render: statusBadge },
      ]}
      fields={[
        { name: 'name', label: 'Name', required: true },
        { name: 'email', label: 'Email', type: 'email', required: true },
        { name: 'password', label: 'Password (leave blank to keep)', type: 'password' },
        { name: 'employee_code', label: 'Employee Code', required: true },
        { name: 'department_id', label: 'Department', type: 'select', options: departments },
        { name: 'designation', label: 'Designation' },
        { name: 'phone', label: 'Phone' },
      ]}
    />
  )
}
