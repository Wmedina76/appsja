# TODO - QR / Link por token (Fase 1: bandeja general por rol)

## Información recolectada
- La app depende de sesión (`api/session.php`) y el frontend redirige según `user.rol`.
- Existen endpoints por rol:
  - Estudiante: `api/subir_solicitud.php`
  - Docente: `api/obtener_docente.php`, `api/marcar_visto.php`
  - Administrativo: `api/obtener_admin.php`, `api/actualizar_estado.php`
- Por lo tanto, el mejor QR/link es uno que incluya `token` y el backend indique qué vista abrir.

## Plan
1. **DB**: agregar tabla `qr_tokens` (token, rol_tipo, usado_en, expira_en opcional, creado_en).
2. **Backend**: crear endpoint `api/qr_redirect.php`.
   - Lee `token` (GET)
   - Valida existencia/vigencia/uso
   - Responde JSON con `{status:'OK', rol:'estudiante'|'docente'|'administrativo'}`
3. **Frontend (index.html)**:
   - Leer `token` de `window.location.search`
   - Llamar `api/qr_redirect.php?token=...`
   - Si no hay sesión: forzar login y, al iniciar sesión, continuar con la vista correcta.
   - Si ya hay sesión: navegar a la vista acorde al rol.
4. **SQL/Docs**: documentar cómo generar tokens y entregarlos por QR.

## Pasos de verificación
- Probar QR de estudiante:
  - abre login si no hay sesión
  - al loguear, entra a “Panel del Estudiante” y muestra “Nueva Solicitud”.
- Probar QR de docente/admin:
  - entra al panel correspondiente y carga la lista.
- Validar seguridad básica:
  - token inválido -> error/ignorar
  - token expirado/usado -> negar

