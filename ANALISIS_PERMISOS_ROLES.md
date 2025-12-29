# 📋 Análisis de Permisos por Rol

## 🎯 Roles del Sistema
- **administrador**: Control total
- **directivo**: Gestión administrativa (similar a admin pero con algunas restricciones)
- **entrenador**: Gestión de equipos y jugadores asignados
- **jugador**: Acceso a su propia información
- **acudiente**: Acceso a información de sus hijos (jugadores)

---

## 📊 Matriz de Permisos por Recurso

### 🔐 Autenticación
| Recurso | Admin | Directivo | Entrenador | Jugador | Acudiente |
|---------|-------|-----------|------------|---------|-----------|
| Login | ✅ | ✅ | ✅ | ✅ | ✅ |
| Register | ✅ | ❌ | ❌ | ❌ | ❌ |
| Logout | ✅ | ✅ | ✅ | ✅ | ✅ |
| Refresh | ✅ | ✅ | ✅ | ✅ | ✅ |
| Me | ✅ | ✅ | ✅ | ✅ | ✅ |

### 👥 Usuarios
| Acción | Admin | Directivo | Entrenador | Jugador | Acudiente |
|--------|-------|-----------|------------|---------|-----------|
| Listar todos | ✅ | ✅ | ❌ | ❌ | ❌ |
| Ver cualquier | ✅ | ✅ | Ver jugadores de sus equipos | Ver su perfil | Ver su perfil |
| Crear | ✅ | ✅ | ❌ | ❌ | ❌ |
| Editar cualquier | ✅ | ✅ | ❌ | Solo su perfil | Solo su perfil |
| Eliminar | ✅ | ❌ | ❌ | ❌ | ❌ |

### ⚽ Jugadores
| Acción | Admin | Directivo | Entrenador | Jugador | Acudiente |
|--------|-------|-----------|------------|---------|-----------|
| Listar todos | ✅ | ✅ | Ver jugadores de sus equipos | ❌ | Ver sus hijos |
| Ver cualquier | ✅ | ✅ | Ver jugadores de sus equipos | Ver su perfil | Ver sus hijos |
| Crear | ✅ | ✅ | ❌ | ❌ | ❌ |
| Editar cualquier | ✅ | ✅ | Editar jugadores de sus equipos | Solo su perfil | ❌ |
| Eliminar | ✅ | ❌ | ❌ | ❌ | ❌ |

### 🏆 Equipos
| Acción | Admin | Directivo | Entrenador | Jugador | Acudiente |
|--------|-------|-----------|------------|---------|-----------|
| Listar todos | ✅ | ✅ | Ver sus equipos | Ver su equipo | Ver equipos de sus hijos |
| Ver cualquier | ✅ | ✅ | Ver sus equipos | Ver su equipo | Ver equipos de sus hijos |
| Crear | ✅ | ✅ | ❌ | ❌ | ❌ |
| Editar cualquier | ✅ | ✅ | Editar sus equipos | ❌ | ❌ |
| Eliminar | ✅ | ❌ | ❌ | ❌ | ❌ |

### 📅 Partidos
| Acción | Admin | Directivo | Entrenador | Jugador | Acudiente |
|--------|-------|-----------|------------|---------|-----------|
| Listar todos | ✅ | ✅ | Ver partidos de sus equipos | Ver partidos de su equipo | Ver partidos de sus hijos |
| Ver cualquier | ✅ | ✅ | Ver partidos de sus equipos | Ver partidos donde participa | Ver partidos de sus hijos |
| Crear | ✅ | ✅ | Crear para sus equipos | ❌ | ❌ |
| Editar cualquier | ✅ | ✅ | Editar partidos de sus equipos | ❌ | ❌ |
| Eliminar | ✅ | ❌ | ❌ | ❌ | ❌ |

### 🏅 Torneos
| Acción | Admin | Directivo | Entrenador | Jugador | Acudiente |
|--------|-------|-----------|------------|---------|-----------|
| Listar todos | ✅ | ✅ | Ver torneos de sus equipos | Ver torneos donde participa | Ver torneos de sus hijos |
| Ver cualquier | ✅ | ✅ | Ver torneos de sus equipos | Ver torneos donde participa | Ver torneos de sus hijos |
| Crear | ✅ | ✅ | ❌ | ❌ | ❌ |
| Editar cualquier | ✅ | ✅ | ❌ | ❌ | ❌ |
| Eliminar | ✅ | ❌ | ❌ | ❌ | ❌ |

### 💰 Pagos
| Acción | Admin | Directivo | Entrenador | Jugador | Acudiente |
|--------|-------|-----------|------------|---------|-----------|
| Listar todos | ✅ | ✅ | Ver pagos de sus jugadores | Ver sus pagos | Ver pagos de sus hijos |
| Ver cualquier | ✅ | ✅ | Ver pagos de sus jugadores | Ver sus pagos | Ver pagos de sus hijos |
| Crear | ✅ | ✅ | ❌ | ❌ | ✅ (pagos de sus hijos) |
| Editar cualquier | ✅ | ✅ | ❌ | ❌ | Editar pagos de sus hijos |
| Eliminar | ✅ | ❌ | ❌ | ❌ | ❌ |

### ✅ Asistencias
| Acción | Admin | Directivo | Entrenador | Jugador | Acudiente |
|--------|-------|-----------|------------|---------|-----------|
| Listar todas | ✅ | ✅ | Ver asistencias de sus jugadores | Ver sus asistencias | Ver asistencias de sus hijos |
| Ver cualquier | ✅ | ✅ | Ver asistencias de sus jugadores | Ver sus asistencias | Ver asistencias de sus hijos |
| Crear | ✅ | ✅ | Crear para sus jugadores | ❌ | ❌ |
| Editar cualquier | ✅ | ✅ | Editar asistencias de sus jugadores | ❌ | ❌ |
| Eliminar | ✅ | ❌ | ❌ | ❌ | ❌ |

### 🩹 Lesiones
| Acción | Admin | Directivo | Entrenador | Jugador | Acudiente |
|--------|-------|-----------|------------|---------|-----------|
| Listar todas | ✅ | ✅ | Ver lesiones de sus jugadores | Ver sus lesiones | Ver lesiones de sus hijos |
| Ver cualquier | ✅ | ✅ | Ver lesiones de sus jugadores | Ver sus lesiones | Ver lesiones de sus hijos |
| Crear | ✅ | ✅ | Crear para sus jugadores | ❌ | ❌ |
| Editar cualquier | ✅ | ✅ | Editar lesiones de sus jugadores | ❌ | ❌ |
| Eliminar | ✅ | ❌ | ❌ | ❌ | ❌ |

### 📋 Categorías
| Acción | Admin | Directivo | Entrenador | Jugador | Acudiente |
|--------|-------|-----------|------------|---------|-----------|
| Listar todas | ✅ | ✅ | ✅ | ✅ | ✅ |
| Ver cualquier | ✅ | ✅ | ✅ | ✅ | ✅ |
| Crear | ✅ | ✅ | ❌ | ❌ | ❌ |
| Editar cualquier | ✅ | ✅ | ❌ | ❌ | ❌ |
| Eliminar | ✅ | ❌ | ❌ | ❌ | ❌ |

### 💵 Cuotas
| Acción | Admin | Directivo | Entrenador | Jugador | Acudiente |
|--------|-------|-----------|------------|---------|-----------|
| Listar todas | ✅ | ✅ | ✅ | ✅ | ✅ |
| Ver cualquier | ✅ | ✅ | ✅ | ✅ | ✅ |
| Crear | ✅ | ✅ | ❌ | ❌ | ❌ |
| Editar cualquier | ✅ | ✅ | ❌ | ❌ | ❌ |
| Eliminar | ✅ | ❌ | ❌ | ❌ | ❌ |

### 📦 Inventario
| Acción | Admin | Directivo | Entrenador | Jugador | Acudiente |
|--------|-------|-----------|------------|---------|-----------|
| Listar todo | ✅ | ✅ | ✅ | ❌ | ❌ |
| Ver cualquier | ✅ | ✅ | ✅ | ❌ | ❌ |
| Crear | ✅ | ✅ | ❌ | ❌ | ❌ |
| Editar cualquier | ✅ | ✅ | ❌ | ❌ | ❌ |
| Eliminar | ✅ | ❌ | ❌ | ❌ | ❌ |

### 🔔 Notificaciones
| Acción | Admin | Directivo | Entrenador | Jugador | Acudiente |
|--------|-------|-----------|------------|---------|-----------|
| Listar todas | ✅ | ✅ | Ver sus notificaciones | Ver sus notificaciones | Ver sus notificaciones |
| Ver cualquier | ✅ | ✅ | Ver sus notificaciones | Ver sus notificaciones | Ver sus notificaciones |
| Crear | ✅ | ✅ | ❌ | ❌ | ❌ |
| Editar cualquier | ✅ | ✅ | Editar sus notificaciones | Editar sus notificaciones | Editar sus notificaciones |
| Eliminar | ✅ | ✅ | Eliminar sus notificaciones | Eliminar sus notificaciones | Eliminar sus notificaciones |

### 📸 Fotos Usuario
| Acción | Admin | Directivo | Entrenador | Jugador | Acudiente |
|--------|-------|-----------|------------|---------|-----------|
| Listar todas | ✅ | ✅ | Ver fotos de sus jugadores | Ver sus fotos | Ver fotos de sus hijos |
| Ver cualquier | ✅ | ✅ | Ver fotos de sus jugadores | Ver sus fotos | Ver fotos de sus hijos |
| Crear | ✅ | ✅ | ❌ | Crear sus fotos | Crear fotos de sus hijos |
| Editar cualquier | ✅ | ✅ | ❌ | Editar sus fotos | Editar fotos de sus hijos |
| Eliminar | ✅ | ✅ | ❌ | Eliminar sus fotos | Eliminar fotos de sus hijos |

---

## 🎯 Agrupación de Rutas por Middleware

### 1. **Rutas Públicas** (Sin autenticación)
- POST /login
- POST /register

### 2. **Rutas Autenticadas** (Cualquier usuario autenticado)
- POST /logout
- POST /refresh
- GET /me
- GET /notificaciones (sus propias)
- GET /notificaciones/{id} (sus propias)
- PUT /notificaciones/{id}/marcar-leida (sus propias)

### 3. **Rutas de Solo Lectura Pública** (Cualquier usuario autenticado)
- GET /categorias
- GET /categorias/{id}
- GET /cuotas
- GET /cuotas/{id}

### 4. **Rutas de Administración Completa** (admin, directivo)
- Usuarios (CRUD completo)
- Categorías (CRUD completo)
- Cuotas (CRUD completo)
- Inventario (CRUD completo)
- Torneos (CRUD completo)
- Partidos (CRUD completo)
- Equipos (CRUD completo)
- Jugadores (CRUD completo)
- Pagos (CRUD completo)
- Asistencias (CRUD completo)
- Lesiones (CRUD completo)
- Alineaciones (CRUD completo)
- DetallesPartido (CRUD completo)
- InscripcionesTorneo (CRUD completo)
- Notificaciones (CRUD completo)
- FotosUsuario (CRUD completo)
- Entrenadores (CRUD completo)
- Acudientes (CRUD completo)

### 5. **Rutas de Entrenador** (entrenador)
- GET /equipos (sus equipos)
- GET /equipos/{id} (sus equipos)
- GET /jugadores (jugadores de sus equipos)
- GET /jugadores/{id} (jugadores de sus equipos)
- PUT /jugadores/{id} (jugadores de sus equipos)
- GET /partidos (partidos de sus equipos)
- GET /partidos/{id} (partidos de sus equipos)
- POST /partidos (crear para sus equipos)
- PUT /partidos/{id} (editar partidos de sus equipos)
- GET /asistencias (de sus jugadores)
- POST /asistencias (para sus jugadores)
- PUT /asistencias/{id} (de sus jugadores)
- GET /lesiones (de sus jugadores)
- POST /lesiones (para sus jugadores)
- PUT /lesiones/{id} (de sus jugadores)
- GET /alineaciones (de sus partidos)
- POST /alineaciones (para sus partidos)
- PUT /alineaciones/{id} (de sus partidos)
- GET /torneos (donde participan sus equipos)
- GET /torneos/{id} (donde participan sus equipos)

### 6. **Rutas de Jugador** (jugador)
- GET /jugadores/{id} (solo su perfil)
- PUT /jugadores/{id} (solo su perfil)
- GET /equipos/{id} (su equipo)
- GET /partidos (donde participa)
- GET /partidos/{id} (donde participa)
- GET /asistencias (sus asistencias)
- GET /asistencias/{id} (sus asistencias)
- GET /lesiones (sus lesiones)
- GET /lesiones/{id} (sus lesiones)
- GET /pagos (sus pagos)
- GET /pagos/{id} (sus pagos)
- GET /torneos (donde participa)
- GET /torneos/{id} (donde participa)
- GET /fotos-usuario (sus fotos)
- POST /fotos-usuario (sus fotos)
- PUT /fotos-usuario/{id} (sus fotos)
- DELETE /fotos-usuario/{id} (sus fotos)

### 7. **Rutas de Acudiente** (acudiente)
- GET /jugadores (sus hijos)
- GET /jugadores/{id} (sus hijos)
- GET /equipos/{id} (equipos de sus hijos)
- GET /partidos (partidos de sus hijos)
- GET /partidos/{id} (partidos de sus hijos)
- GET /asistencias (de sus hijos)
- GET /asistencias/{id} (de sus hijos)
- GET /lesiones (de sus hijos)
- GET /lesiones/{id} (de sus hijos)
- GET /pagos (de sus hijos)
- GET /pagos/{id} (de sus hijos)
- POST /pagos (pagos de sus hijos)
- PUT /pagos/{id} (pagos de sus hijos)
- GET /torneos (donde participan sus hijos)
- GET /torneos/{id} (donde participan sus hijos)
- GET /fotos-usuario (fotos de sus hijos)
- POST /fotos-usuario (fotos de sus hijos)
- PUT /fotos-usuario/{id} (fotos de sus hijos)
- DELETE /fotos-usuario/{id} (fotos de sus hijos)

---

## 🔧 Middlewares a Crear

1. **EnsureRole** - Verifica que el usuario tenga uno de los roles especificados
2. **EnsureAdminOrDirectivo** - Solo admin y directivo
3. **EnsureEntrenador** - Solo entrenador
4. **EnsureJugador** - Solo jugador
5. **EnsureAcudiente** - Solo acudiente
6. **EnsureAuthenticated** - Ya existe (auth:api)

---

## 📝 Notas Importantes

- **Admin puede hacer TODO** - No necesita validaciones adicionales
- **Directivo** - Similar a admin pero sin eliminar recursos críticos
- **Entrenador** - Acceso limitado a sus equipos y jugadores (validado por policies)
- **Jugador** - Solo su información (validado por policies)
- **Acudiente** - Solo información de sus hijos (validado por policies)
- Las **policies** ya manejan la lógica de acceso granular
- Los **middlewares** solo verifican roles a nivel de ruta para agrupar y simplificar

