# Café Serrano - Sistema Web SOA

Proyecto final de la materia de Arquitectura Orientada a Servicios (SOA). Consiste en un e-commerce completo para una cafetería, dividido en una arquitectura de microservicios.

## 🏗️ Arquitectura del Proyecto
El sistema está dividido en 3 microservicios independientes:
*   **Frontend:** Interfaz de usuario (Puerto 8000).
*   **Servicio de Productos:** API que devuelve el menú y stock en JSON (Puerto 8082).
*   **Servicio de Pedidos:** API que procesa los pagos y guarda las órdenes (Puerto 8081).
*   **Base de Datos:** MySQL (Puerto 3307).

## 🚀 Requisitos Previos
Para ejecutar este proyecto, necesitas tener instalado:
*   [Docker Desktop](https://www.docker.com/products/docker-desktop/)

## 🛠️ Instalación y Ejecución

Sigue estos pasos para levantar el proyecto en tu computadora:

1. **Clona este repositorio:**
   ```bash
   git clone https://github.com/l22141311-Brandon/cafe-serrano-soa.git
