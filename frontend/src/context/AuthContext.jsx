import { createContext, useCallback, useContext, useEffect, useState } from 'react'
import client, { clearToken, getToken, setToken, setUnauthorizedHandler } from '../api/client'

const AuthContext = createContext(null)

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null)
  const [loading, setLoading] = useState(true)

  const logout = useCallback(async () => {
    try {
      if (getToken()) await client.post('/auth/logout')
    } catch {
      // ignore network errors on logout
    }
    clearToken()
    setUser(null)
  }, [])

  // Global 401 handler: drop the session so ProtectedRoute redirects to login.
  useEffect(() => {
    setUnauthorizedHandler(() => setUser(null))
  }, [])

  // Restore session on first load if a token is present.
  useEffect(() => {
    const boot = async () => {
      if (!getToken()) {
        setLoading(false)
        return
      }
      try {
        const { data } = await client.get('/auth/me')
        setUser(data.data)
      } catch {
        clearToken()
      } finally {
        setLoading(false)
      }
    }
    boot()
  }, [])

  const login = useCallback(async (email, password) => {
    const { data } = await client.post('/auth/login', { email, password })
    setToken(data.data.token)
    setUser(data.data.user)
    return data.data.user
  }, [])

  const value = { user, loading, login, logout, setUser }

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>
}

export const useAuth = () => {
  const ctx = useContext(AuthContext)
  if (!ctx) throw new Error('useAuth must be used within AuthProvider')
  return ctx
}
