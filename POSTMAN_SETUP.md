# 🚀 Configuración de Postman para Autenticación JWT

## ✅ Opción Recomendada: Script Automático (La Más Fácil)

Esta es la mejor opción porque Postman maneja todo automáticamente.

### Paso 1: Configurar el Script en la Petición de Login

1. Abre la petición **POST** `/api/v1/login`
2. Ve a la pestaña **Tests** (no "Pre-request Script")
3. Pega este código:

```javascript
// Extraer token de la respuesta y guardarlo como variable
if (pm.response.code === 200) {
    const response = pm.response.json();
    
    // El token viene en response.data.token (solo en desarrollo)
    if (response.data && response.data.token) {
        pm.environment.set("jwt_token", response.data.token);
        console.log("✅ Token guardado en variable jwt_token");
    }
    
    // También intentar extraer de la cookie (por si acaso)
    const cookies = pm.cookies.toObject();
    if (cookies.jwt_token) {
        pm.environment.set("jwt_token", cookies.jwt_token);
        console.log("✅ Token extraído de cookie");
    }
}
```

### Paso 2: Configurar Variables de Entorno

1. Clic en el ícono de **ojo** (👁️) arriba a la derecha
2. Clic en **"Add"** o **"Edit"** para crear/editar un entorno
3. Crea una variable llamada `jwt_token` (se llenará automáticamente)

### Paso 3: Configurar las Peticiones Protegidas

En **cada petición protegida** (logout, me, refresh, etc.):

1. Ve a la pestaña **Authorization**
2. Selecciona tipo: **Bearer Token**
3. En el campo Token, escribe: `{{jwt_token}}`

**O alternativamente:**

1. Ve a la pestaña **Headers**
2. Agrega:
   - Key: `Authorization`
   - Value: `Bearer {{jwt_token}}`

### Paso 4: ¡Listo! 🎉

Ahora el flujo es:
1. Haces login → El script guarda el token automáticamente
2. Haces logout/me/etc → Postman usa `{{jwt_token}}` automáticamente

---

## 🔄 Opción Alternativa: Usar Cookies de Postman

Postman puede manejar cookies automáticamente, pero a veces falla en desarrollo.

### Configuración:

1. Ve a **Settings** (⚙️) → **General**
2. Asegúrate de que **"Automatically follow redirects"** esté activado
3. Ve a **Settings** → **Cookies**
4. Asegúrate de que **"Manage Cookies"** esté activado

### Uso:

1. Haz login normalmente
2. Postman debería guardar la cookie automáticamente
3. En peticiones protegidas, la cookie se envía automáticamente

**⚠️ Nota:** Esta opción puede fallar si:
- La cookie tiene `secure: true` en desarrollo
- Hay problemas con `sameSite` en localhost
- Postman no maneja bien las cookies HttpOnly

---

## 📋 Opción Manual (Si las anteriores fallan)

Si nada funciona, puedes copiar el token manualmente:

### Paso 1: Después del Login

1. Ve a la pestaña **Cookies** en la respuesta
2. Busca `jwt_token` y copia su valor
3. O ve a la respuesta JSON y copia `data.token`

### Paso 2: En Peticiones Protegidas

1. Ve a **Headers**
2. Agrega:
   - Key: `Authorization`
   - Value: `Bearer TU_TOKEN_AQUI` (pega el token)

---

## 🧪 Colección de Postman Recomendada

Crea una colección con este orden:

```
📁 Auth Collection
  ├── 🔓 POST /api/v1/register
  ├── 🔓 POST /api/v1/login (con script en Tests)
  ├── 🔒 GET /api/v1/me (con Authorization: Bearer {{jwt_token}})
  ├── 🔒 POST /api/v1/logout (con Authorization: Bearer {{jwt_token}})
  └── 🔒 POST /api/v1/refresh (con Authorization: Bearer {{jwt_token}})
```

---

## ✅ Verificación

Para verificar que funciona:

1. **Login:**
   ```json
   POST /api/v1/login
   {
     "email": "admin@gmail.com",
     "password": "password123"
   }
   ```
   - Deberías ver en la consola: `✅ Token guardado en variable jwt_token`
   - La respuesta debe incluir `data.token` (en desarrollo)

2. **Me:**
   ```json
   GET /api/v1/me
   Headers: Authorization: Bearer {{jwt_token}}
   ```
   - Deberías recibir los datos del usuario

3. **Logout:**
   ```json
   POST /api/v1/logout
   Headers: Authorization: Bearer {{jwt_token}}
   ```
   - Debería funcionar sin errores

---

## 🐛 Troubleshooting

### Error: "Unauthenticated"
- ✅ Verifica que el script de login se ejecutó correctamente
- ✅ Verifica que la variable `jwt_token` existe en el entorno
- ✅ Verifica que usas `{{jwt_token}}` (con dobles llaves)
- ✅ Verifica que el token no expiró (TTL por defecto: 60 minutos)

### El token no se guarda
- ✅ Verifica que el script está en la pestaña **Tests** (no "Pre-request Script")
- ✅ Verifica que la respuesta del login es 200
- ✅ Verifica que `response.data.token` existe en la respuesta

### Cookies no funcionan
- ✅ Usa la Opción 1 (Script automático) en su lugar
- ✅ Verifica que Postman tiene habilitado el manejo de cookies
- ✅ Prueba con el header Authorization manualmente

---

## 📝 Resumen

**Para Postman, la mejor opción es:**
1. ✅ Script automático en la petición de login
2. ✅ Variable de entorno `{{jwt_token}}`
3. ✅ Header `Authorization: Bearer {{jwt_token}}` en peticiones protegidas

**Esto es solo para desarrollo/testing. En producción, el frontend usará cookies automáticamente.**

