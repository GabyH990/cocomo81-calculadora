# Calculadora de Costos de Software — COCOMO ’81 (Intermedio)

App web en **PHP + MySQL + HTML/CSS/JS** para estimar **PM (persona-mes)**, **TDEV (meses)**, **equipo promedio** y **costo**, usando **COCOMO I (modelo intermedio)** con 15 factores de costo (EAF = ∏ EM).

## Funcionalidad
- Formulario: **título de proyecto**, **fecha**, **KSLOC**, **modo** (Orgánico / Semiacoplado / Empotrado), **salario** y selección de **drivers** por nivel.
- Resultados: PM nominal y ajustado, TDEV, equipo, costo, **EAF** y **EM** utilizados; distribución de esfuerzo por fases.
- **Guardar** en **MySQL** (proyectos + factores).
- **Mis proyectos**: listado con selección y **comparación de 2–3 proyectos** (tabla + gráfico).
- **Comparar modos** del mismo proyecto (Orgánico vs Semi vs Empotrado) y versión para **imprimir/guardar PDF**.
- **Análisis de sensibilidad** (impacto de un factor variando niveles, manteniendo lo demás fijo).
- Exportes **PDF** mediante vistas **print-friendly** (Imprimir → Guardar como PDF).

## Requisitos
- PHP 8.1+ con PDO MySQL
- MySQL/MariaDB (ej. XAMPP)
- Navegador moderno (Chart.js por CDN)

## Instalación
1. Crear la base y tablas:
   ```sql
   -- ver docs/schema.sql
