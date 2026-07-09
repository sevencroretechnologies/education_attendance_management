import { Link } from 'react-router-dom'

export function NotFound() {
  return (
    <div className="error-page">
      <h1>404</h1>
      <p>Page not found.</p>
      <Link to="/" className="btn btn--primary">
        Go home
      </Link>
    </div>
  )
}

export function Forbidden() {
  return (
    <div className="error-page">
      <h1>403</h1>
      <p>You do not have permission to access this page.</p>
      <Link to="/" className="btn btn--primary">
        Go home
      </Link>
    </div>
  )
}
