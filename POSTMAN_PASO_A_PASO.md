# 📝 Postman: Configuración Paso a Paso

## 🔍 Paso 1: Crear/Seleccionar Entorno

### Opción A: Desde el Menú Superior
1. Busca en la **barra superior** de Postman
2. Verás un dropdown que dice **"No Environment"** o el nombre de un entorno
3. Clic en ese dropdown
4. Clic en **"Add"** o **"+"** para crear uno nuevo
5. Nómbralo: `Local Development` o `Backend API`
6. Clic en **"Add"**

### Opción B: Desde el Menú Lateral
1. En el **panel izquierdo**, busca la sección **"Environments"**
2. Si no la ves, busca un ícono de **engranaje** (⚙️) o **"Manage Environments"**
3. Clic en **"+"** o **"Add"** para crear uno nuevo
4. Nómbralo: `Local Development`
5. Clic en **"Add"**

### Opción C: Desde Settings
1. Clic en el ícono de **engranaje** (⚙️) arriba a la derecha
2. Busca **"Environments"** en el menú
3. Clic en **"Add"** o **"+"**
4. Crea un entorno llamado `Local Development`

## 🔧 Paso 2: Agregar Variable al Entorno

Una vez creado el entorno:

1. **Selecciona el entorno** desde el dropdown superior (debe decir "Local Development")
2. Clic en el **dropdown del entorno** nuevamente
3. Selecciona **"Edit"** o **"Manage Environments"**
4. En la lista de variables, agrega:
   - **Variable:** `jwt_token`
   - **Initial Value:** (déjalo vacío)
   - **Current Value:** (déjalo vacío)
5. Clic en **"Save"**

**O más fácil:**
- El script lo creará automáticamente cuando hagas login
- Solo asegúrate de tener un entorno seleccionado

## 📝 Paso 3: Configurar Script en Login

1. Abre la petición **POST** `/api/v1/login`
2. Ve a la pestaña **"Tests"** (abajo, junto a "Pre-request Script")
3. Pega este código:

```javascript
// Extraer token de la respuesta y guardarlo como variable
if (pm.response.code === 200) {
    const response = pm.response.json();
    
    // El token viene en response.data.token (solo en desarrollo)
    if (response.data && response.data.token) {
        pm.environment.set("jwt_token", response.data.token);
        console.log("✅ Token guardado: " + response.data.token.substring(0, 20) + "...");
    } else {
        console.log("⚠️ No se encontró token en la respuesta");
        console.log("Respuesta completa:", JSON.stringify(response, null, 2));
    }
}
```

4. **Asegúrate de que el entorno esté seleccionado** (dropdown superior debe decir "Local Development")

## 🧪 Paso 4: Probar el Login

1. Ve a la petición **POST** `/api/v1/login`
2. En la pestaña **Body**, asegúrate de tener:
```json
{
  "email": "admin@gmail.com",
  "password": "password123"
}
```
3. Clic en **"Send"**
4. Ve a la pestaña **"Test Results"** (abajo de la respuesta)
5. Deberías ver: `✅ Token guardado: ...`
6. Si ves el mensaje, el script funcionó

## 🔐 Paso 5: Configurar Petición Protegida (/me)

1. Abre la petición **GET** `/api/v1/me`
2. Ve a la pestaña **"Authorization"**
3. En **Type**, selecciona: **"Bearer Token"**
4. En el campo **Token**, escribe: `{{jwt_token}}`
   - (Con las dobles llaves {{ }})
5. **IMPORTANTE:** Asegúrate de que el entorno "Local Development" esté seleccionado
6. Clic en **"Send"**

### Alternativa: Usar Headers Manualmente

Si no funciona con Authorization:

1. Ve a la pestaña **"Headers"**
2. Agrega un nuevo header:
   - **Key:** `Authorization`
   - **Value:** `Bearer {{jwt_token}}`
3. Clic en **"Send"**

## ✅ Verificación

### Verificar que la Variable Existe:

1. Clic en el **dropdown del entorno** (arriba a la derecha)
2. Selecciona **"Edit"** o **"Manage Environments"**
3. Deberías ver `jwt_token` con un valor (el token)

### Verificar en la Consola:

1. Abre la **consola de Postman**: `View` → `Show Postman Console` (o `Ctrl+Alt+C`)
2. Haz login
3. Deberías ver: `✅ Token guardado: ...`

## 🐛 Troubleshooting

### No veo el dropdown de entornos
- Busca en la **barra superior**, a la derecha del botón "Send"
- O ve a `View` → `Environments`

### El script no guarda el token
- ✅ Verifica que el entorno esté **seleccionado** (no "No Environment")
- ✅ Verifica que el script esté en la pestaña **"Tests"** (no "Pre-request Script")
- ✅ Verifica que la respuesta del login sea **200 OK**
- ✅ Abre la consola (`Ctrl+Alt+C`) para ver mensajes de error

### La variable no se usa en /me
- ✅ Verifica que escribiste `{{jwt_token}}` con **dobles llaves**
- ✅ Verifica que el entorno esté **seleccionado**
- ✅ Verifica que la variable existe (Edit → Manage Environments)

### Sigue dando 401 Unauthorized
- ✅ Asegúrate de hacer **login primero**
- ✅ Verifica que el token se guardó (consola o Edit Environments)
- ✅ Verifica que usas `{{jwt_token}}` (no solo `jwt_token`)
- ✅ Verifica que el header es: `Bearer {{jwt_token}}` (con "Bearer " al inicio)

## 📸 Ubicaciones Visuales

```
Postman Interface:
┌─────────────────────────────────────────┐
│ [No Environment ▼]  [Send]              │ ← Dropdown de entorno aquí
├─────────────────────────────────────────┤
│ GET http://localhost:8000/api/v1/me     │
│                                         │
│ [Params] [Auth] [Headers] [Body] [Tests]│ ← Pestaña Tests aquí
│                                         │
│ [Script aquí]                           │
└─────────────────────────────────────────┘
```

## 🎯 Resumen Rápido

1. ✅ Crear entorno: Dropdown superior → Add
2. ✅ Seleccionar entorno: Dropdown superior → "Local Development"
3. ✅ Script en login: Pestaña "Tests" → Pegar código
4. ✅ Hacer login: Send → Verificar consola
5. ✅ Configurar /me: Pestaña "Authorization" → Bearer Token → `{{jwt_token}}`
6. ✅ Probar /me: Send → Debería funcionar

