export default function Loading({ full }) {
  return (
    <div className={full ? 'loading loading--full' : 'loading'}>
      <div className="spinner" />
    </div>
  )
}
