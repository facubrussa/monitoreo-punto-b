# PuntoB - Sistema de Monitoreo de Estaciones MT ⚡

![Versión](https://img.shields.io/badge/version-1.0.0-blue)
![Entorno](https://img.shields.io/badge/environment-XAMPP-orange)

**PuntoB** es una plataforma minimalista diseñada para la visualización y monitoreo de datos provenientes de Estaciones de Media Tensión. Permite supervisar en tiempo real las mediciones de sensores (Tensión, Corriente, Potencia) y analizar la distribución de hardware por estación mediante un dashboard intuitivo.

## 🚀 Características

- **Dashboard Premium**: Interfaz minimalista con tipografía Montserrat y diseño responsivo.
- **Visualización de Datos**: Tabla dinámica con los últimos registros de sensores.
- **Gráficos Estadísticos**: Gráfico de barras moderno utilizando `Chart.js` para mostrar la cantidad de sensores por central.
- **Arquitectura Limpia**: Separación de lógica de base de datos (PHP), estructura (HTML), diseño (CSS) y comportamiento (JS).

## 🛠️ Tecnologías Utilizadas

- **Backend**: PHP 8.x
- **Base de Datos**: MariaDB / MySQL
- **Frontend**: HTML5, CSS3 (Custom Properties), JavaScript (ES6)[cite: 1]
- **Librerías**: Chart.js[cite: 1]
- **Tipografía**: Montserrat (Google Fonts)

## 📦 Instalación

1. **Clonar o descargar**: Coloca los archivos del proyecto en tu carpeta de servidor local:
   ```bash
   C:/xampp/htdocs/monitoreo/