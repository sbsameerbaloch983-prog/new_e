const API_BASE_URL = 'http://localhost:8000/api';

export async function fetchWithAuth(endpoint: string, options: RequestInit = {}) {
  const token = localStorage.getItem('admin_token');
  
  const headers = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
    ...options.headers,
  };

  const response = await fetch(`${API_BASE_URL}${endpoint}`, {
    ...options,
    headers,
  });

  if (response.status === 401) {
    localStorage.removeItem('admin_token');
    window.location.href = '/login';
    throw new Error('Unauthorized');
  }

  if (!response.ok) {
    const error = await response.json().catch(() => ({ message: 'Something went wrong' }));
    throw new Error(error.message || 'Something went wrong');
  }

  return response.json();
}

export const api = {
  auth: {
    login: (credentials: any) => fetchWithAuth('/login', {
      method: 'POST',
      body: JSON.stringify(credentials),
    }),
    me: () => fetchWithAuth('/me'),
    logout: () => fetchWithAuth('/logout', { method: 'POST' }),
  },
  dashboard: {
    getStats: () => fetchWithAuth('/dashboard/stats'),
  },
  products: {
    getAll: () => fetchWithAuth('/products'),
    getOne: (id: string) => fetchWithAuth(`/products/${id}`),
    create: (data: any) => fetchWithAuth('/products', {
      method: 'POST',
      body: JSON.stringify(data),
    }),
    update: (id: string, data: any) => fetchWithAuth(`/products/${id}`, {
      method: 'PUT',
      body: JSON.stringify(data),
    }),
    delete: (id: string) => fetchWithAuth(`/products/${id}`, {
      method: 'DELETE',
    }),
  },
  orders: {
    getAll: () => fetchWithAuth('/orders'),
    getOne: (id: string) => fetchWithAuth(`/orders/${id}`),
    updateStatus: (id: string, status: string) => fetchWithAuth(`/orders/${id}/status`, {
      method: 'PATCH',
      body: JSON.stringify({ status }),
    }),
  },
  customers: {
    getAll: () => fetchWithAuth('/customers'),
    getOne: (id: string) => fetchWithAuth(`/customers/${id}`),
  },
};
