# Guía de Autenticación desde el Frontend

## 🎯 Cómo Funciona

Desde un navegador web, las cookies HttpOnly funcionan **automáticamente**. El navegador:
1. ✅ Recibe la cookie del servidor después del login
2. ✅ La guarda automáticamente (no accesible desde JavaScript por seguridad)
3. ✅ La envía automáticamente en cada petición al mismo dominio
4. ✅ La elimina cuando expira o cuando el servidor la borra

## 📋 Configuración Necesaria

### 1. Variables de Entorno (.env)

```env
# URL de tu frontend
FRONTEND_URL=http://localhost:3000
FRONTEND_URL_ALT=http://localhost:5173

# O en producción:
# FRONTEND_URL=https://tudominio.com
```

### 2. CORS Configurado

Ya está configurado en `config/cors.php` con:
- `supports_credentials: true` - Permite cookies en peticiones CORS
- Orígenes permitidos desde variables de entorno

## 💻 Ejemplos de Código Frontend

### React / Next.js con Fetch

```javascript
// services/authService.js
const API_URL = 'http://localhost:8000/api/v1';

// Login
export const login = async (email, password) => {
  const response = await fetch(`${API_URL}/login`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    credentials: 'include', // ⚠️ IMPORTANTE: Permite enviar cookies
    body: JSON.stringify({ email, password }),
  });

  if (!response.ok) {
    throw new Error('Error en el login');
  }

  const data = await response.json();
  
  // ⚠️ IMPORTANTE: El token viene en data.data.token (solo en desarrollo)
  // pero NO debes usarlo. El navegador ya tiene la cookie automáticamente.
  // Solo usa los datos del usuario:
  return {
    usuario: data.data.usuario,
    // NO usar: data.data.token ❌
  };
};

// Logout
export const logout = async () => {
  const response = await fetch(`${API_URL}/logout`, {
    method: 'POST',
    credentials: 'include', // ⚠️ IMPORTANTE: Envía la cookie automáticamente
  });

  if (!response.ok) {
    throw new Error('Error en el logout');
  }

  return response.json();
};

// Obtener usuario autenticado
export const getMe = async () => {
  const response = await fetch(`${API_URL}/me`, {
    method: 'GET',
    credentials: 'include', // ⚠️ IMPORTANTE: Envía la cookie automáticamente
  });

  if (!response.ok) {
    throw new Error('No autenticado');
  }

  return response.json();
};
```

### React con Axios

```javascript
// services/api.js
import axios from 'axios';

const api = axios.create({
  baseURL: 'http://localhost:8000/api/v1',
  withCredentials: true, // ⚠️ IMPORTANTE: Envía cookies automáticamente
  headers: {
    'Content-Type': 'application/json',
  },
});

// Login
export const login = async (email, password) => {
  const { data } = await api.post('/login', { email, password });
  return data;
};

// Logout
export const logout = async () => {
  const { data } = await api.post('/logout');
  return data;
};

// Obtener usuario autenticado
export const getMe = async () => {
  const { data } = await api.get('/me');
  return data;
};

export default api;
```

### React Hook de Ejemplo

```javascript
// hooks/useAuth.js
import { useState, useEffect } from 'react';
import { login, logout, getMe } from '../services/authService';

export const useAuth = () => {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    // Verificar si hay sesión al cargar
    checkAuth();
  }, []);

  const checkAuth = async () => {
    try {
      const response = await getMe();
      setUser(response.data.usuario);
    } catch (error) {
      setUser(null);
    } finally {
      setLoading(false);
    }
  };

  const handleLogin = async (email, password) => {
    try {
      const response = await login(email, password);
      setUser(response.data.usuario);
      return response;
    } catch (error) {
      throw error;
    }
  };

  const handleLogout = async () => {
    try {
      await logout();
      setUser(null);
    } catch (error) {
      throw error;
    }
  };

  return {
    user,
    loading,
    login: handleLogin,
    logout: handleLogout,
    checkAuth,
  };
};
```

### Vue.js con Axios

```javascript
// services/api.js
import axios from 'axios';

const api = axios.create({
  baseURL: 'http://localhost:8000/api/v1',
  withCredentials: true, // ⚠️ IMPORTANTE
});

export const authService = {
  login: (email, password) => api.post('/login', { email, password }),
  logout: () => api.post('/logout'),
  me: () => api.get('/me'),
};
```

### JavaScript Vanilla

```javascript
// auth.js
const API_URL = 'http://localhost:8000/api/v1';

async function login(email, password) {
  const response = await fetch(`${API_URL}/login`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    credentials: 'include', // ⚠️ IMPORTANTE
    body: JSON.stringify({ email, password }),
  });
  return response.json();
}

async function logout() {
  const response = await fetch(`${API_URL}/logout`, {
    method: 'POST',
    credentials: 'include', // ⚠️ IMPORTANTE
  });
  return response.json();
}

async function getMe() {
  const response = await fetch(`${API_URL}/me`, {
    credentials: 'include', // ⚠️ IMPORTANTE
  });
  return response.json();
}
```

## 🔑 Puntos Clave

### ✅ Lo que SÍ debes hacer:

1. **Usar `credentials: 'include'` (Fetch) o `withCredentials: true` (Axios)**
   - Esto permite que el navegador envíe cookies en peticiones cross-origin

2. **No intentar leer la cookie desde JavaScript**
   - La cookie es HttpOnly, no es accesible desde `document.cookie`
   - Esto es por seguridad (protege contra XSS)

3. **El navegador maneja todo automáticamente**
   - No necesitas guardar el token manualmente
   - No necesitas agregarlo a los headers
   - El middleware `JwtFromCookie` lo extrae de la cookie automáticamente

### ❌ Lo que NO debes hacer:

1. ❌ Intentar leer `document.cookie` para obtener el token
2. ❌ Guardar el token en localStorage o sessionStorage
3. ❌ Agregar el token manualmente en headers Authorization
4. ❌ Olvidar `credentials: 'include'` en las peticiones
5. ❌ **Usar el token del JSON** (`data.data.token`) - El navegador ya tiene la cookie automáticamente

## 🔄 Flujo Completo

```
1. Usuario hace login
   ↓
2. Frontend: POST /api/v1/login con { email, password }
   ↓
3. Backend: Valida credenciales → Genera JWT → Establece cookie HttpOnly
   ↓
4. Navegador: Recibe cookie y la guarda automáticamente
   ↓
5. Frontend: Hace peticiones protegidas (ej: GET /api/v1/me)
   ↓
6. Navegador: Envía cookie automáticamente (gracias a credentials: 'include')
   ↓
7. Backend: Middleware JwtFromCookie extrae token de cookie → Valida JWT
   ↓
8. Backend: Responde con datos del usuario
```

## 🧪 Pruebas en Desarrollo

### Mismo Dominio (localhost)
- Frontend: `http://localhost:3000`
- Backend: `http://localhost:8000`
- ✅ Funciona con `sameSite: 'lax'`

### Diferentes Puertos (Cross-Origin)
- Frontend: `http://localhost:3000`
- Backend: `http://localhost:8000`
- ⚠️ Requiere CORS configurado (ya está hecho)
- ⚠️ Requiere `credentials: 'include'` en el frontend

## 🚀 Producción

En producción, asegúrate de:

1. **HTTPS obligatorio** (cookies `secure: true` requieren HTTPS)
2. **Dominio configurado** en `config/session.php`
3. **CORS con orígenes específicos** (no `*`)
4. **SameSite: 'none'** para cross-origin (ya configurado)

```env
APP_ENV=production
FRONTEND_URL=https://tudominio.com
SESSION_DOMAIN=.tudominio.com
```

## 📝 Resumen

**Desde el frontend, solo necesitas:**
- ✅ Usar `credentials: 'include'` o `withCredentials: true`
- ✅ Hacer peticiones normales (sin manejar tokens manualmente)
- ✅ El navegador y el backend manejan todo automáticamente

**¡Es así de simple!** 🎉

