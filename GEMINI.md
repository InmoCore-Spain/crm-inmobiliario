# Reglas del Proyecto

## Pruebas y Testing
- **No aplicar pruebas (testing):** Sobre el código creado o modificado no se aplicarán pruebas automatizadas ni suites de testing tras su creación.

## Personalizador y Gestión de Capas / Menús (REGLA CRÍTICA)
- **ESTRICTAMENTE PROHIBIDO REPOBLAR O AUTO-REGENERAR ELEMENTOS VACÍOS:**
  - Cuando el usuario elimina elementos (secciones/capas de una página, o ítems del menú de navegación) y la colección queda en **0 elementos** (array vacío `[]`), este estado vacío es una decisión explícita y deliberada del usuario.
  - **NUNCA** usar comprobaciones de tipo `!empty()`, fallbacks automáticos o condicionales que interpreten un array vacío `[]` como un error o ausencia de configuración para "resucitar" los bloques o enlaces por defecto.
  - El array vacío `[]` debe respetarse siempre en:
    1. Base de datos (`active_sections`, `header_nav_links`).
    2. Estado de borrador en caché (`draft_state`).
    3. Métodos del modelo (`getSectionsForPage()`, `normalizeMenuItems()`).
    4. Componente Livewire (`mount()`, `setPreviewPage()`, inspectores).
    5. Vistas Blade del portal (`portal/home.blade.php`, etc.), mostrando el estado vacío sin bloques.
  - Los valores por defecto **ÚNICAMENTE** se cargan si el valor es estrictamente `null` (primera instalación sin datos) o si el usuario pulsa **explícitamente** el botón de restablecer a fábrica (`resetToFactoryDefaults()`).

## Restricciones en Interfaz de Usuario y Maquetación (REGLA CRÍTICA)
- **ESTRICTAMENTE PROHIBIDO TOCAR LA BARRA SUPERIOR DE NAVEGACIÓN (HEADER):**
  - La barra superior del Customizer (`<header>` con botón de volver al CRM, selectores de página, modos de pantalla, restablecer y publicar) está **COMPLETAMENTE BLINDADA**.
  - Si por alguna razón técnica o de diseño fuera necesario modificar algo allí, está **TERMINANTEMENTE PROHIBIDO** hacer cambios de código directos.
  - El asistente debe **avisar previamente al usuario, explicar la propuesta y esperar su aprobación explícita** antes de escribir o modificar una sola línea en el Header.
