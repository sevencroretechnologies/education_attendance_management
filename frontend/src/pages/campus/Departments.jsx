import CrudPage from '../../components/CrudPage'
import statusBadge from '../../components/statusBadge'

export default function Departments() {
  return (
    <CrudPage
      title="Department"
      endpoint="/campus/departments"
      columns={[
        { key: 'name', label: 'Name' },
        { key: 'code', label: 'Code' },
        { key: 'status', label: 'Status', render: statusBadge },
      ]}
      fields={[
        { name: 'name', label: 'Name', required: true },
        { name: 'code', label: 'Code', required: true },
      ]}
    />
  )
}
