# LeVeL Streetwear Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Dejar operativo el catálogo, carrito y panel básico sobre la arquitectura existente.

**Architecture:** Angular conserva los componentes actuales y usa una API JSON bajo `/server/rest/`. PHP comparte PDO y encapsula las respuestas, mientras el panel usa formularios POST protegidos con CSRF. El carrito conserva cantidades por variante en sesión.

**Tech Stack:** Angular 22, TypeScript, PHP 8, PDO MySQL, MySQL.

**Spec:** `docs/superpowers/specs/2026-12-01-level-streetwear-design.md`

## Global Constraints

- Trabajar sobre `main` y conservar cambios locales ajenos.
- No guardar credenciales reales, no eliminar la copia original y no cambiar datos existentes de MySQL.
- Mantener nombres de componentes cuando no aporten valor los cambios.

## Review Focus

- Producto inactivo o inexistente: API devuelve JSON y estado HTTP correcto.
- Variante sin stock: el servidor no cambia el carrito.
- Operación de carrito rechazada: la cantidad previa queda intacta.
- CSRF inválido: el panel no modifica productos.
- Archivo no permitido: se mantiene la imagen anterior.

### Task 1: Configuración y contratos REST

**Files:** `proxy.conf.json`, `server/conexion/*.php`, `server/rest/*.php`, modelos y servicio Angular.

- [ ] Corregir proxy, conexión PDO y respuestas JSON consistentes.
- [ ] Convertir valores y variantes de catálogo y ficha a contratos tipados.
- [ ] Validar carrito en servidor sin recibir precios.

### Task 2: Interfaz Angular y pruebas

**Files:** `src/app/**`, `src/app/**/*.spec.ts`.

- [ ] Añadir pruebas que definan rutas, contrato HTTP, filtro, ficha, errores y operaciones del carrito.
- [ ] Implementar estados de carga, error y vacío, selección de variante y total del carrito.
- [ ] Ejecutar pruebas de Angular y corregir hasta verde.

### Task 3: Administración PDO

**Files:** `server/admin/*.php`.

- [ ] Sustituir `R::` por PDO y proteger mutaciones con POST y CSRF.
- [ ] Implementar alta, edición, variantes, desactivación e imagen validada.
- [ ] Comprobar la sintaxis de todos los archivos PHP afectados.

### Task 4: Esquema y documentación

**Files:** `sql/001_level_streetwear.sql`, `README.md`, `INFORME_HITO.md`.

- [ ] Mantener esquema idempotente y semillas de DROP 001.
- [ ] Documentar instalación XAMPP, configuración local, comandos y límites de la verificación.
- [ ] Ejecutar `npm ci`, build, tests y las comprobaciones PHP disponibles; registrar resultados reales.
