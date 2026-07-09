import axios from 'axios'

const TOKEN_KEY = 'erp_token'

export const getToken = () => localStorage.getItem(TOKEN_KEY)
export const setToken = (token) => localStorage.setItem(TOKEN_KEY, token)
export const clearToken = () => localStorage.removeItem(TOKEN_KEY)

const client = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || '/api',
  headers: { Accept: 'application/json' },
})

client.interceptors.request.use((config) => {
  const token = getToken()
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

// Callback invoked on 401 so the AuthContext can log the user out globally.
let onUnauthorized = null
export const setUnauthorizedHandler = (fn) => {
  onUnauthorized = fn
}

client.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      clearToken()
      if (onUnauthorized) onUnauthorized()
    }
    return Promise.reject(error)
  },
)

/** Normalises an axios error into a { message, errors } pair. */
export const parseError = (error) => {
  const data = error.response?.data
  return {
    message: data?.message || 'Something went wrong.',
    errors: data?.errors || {},
  }
}

export default client
