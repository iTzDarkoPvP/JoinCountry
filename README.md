# 🌍 JoinCountry

Un plugin ligero para **PocketMine-MP (API 1.11.0 - 2.0.0)** que anuncia la conexión y desconexión de los jugadores mostrando su **país de origen** detectado automáticamente por IP. Ideal para servidores Survival, Factions o PvP que buscan dar información extra a la comunidad sin complicaciones.

---

### ⚡ Función
*   **Detección de País:** Obtiene el país del jugador en tiempo real consultando su dirección IP mediante una API externa.
*   **Anuncios Globales:** Notifica a todo el servidor cuando alguien entra o sale con un mensaje totalmente personalizado.
*   **3 Modos de Visualización:** Elige cómo recibirán los jugadores la noticia:
    *   `1`: Mensaje en el **Chat**.
    *   `2`: Mensaje flotante (**Popup**).
    *   `3`: Texto sobre la barra de herramientas (**Tip**).
*   **Limpieza de Logs:** Elimina los mensajes predeterminados de PocketMine ("jugador se unió") para mostrar solo tu formato personalizado.
*   **Sistema de Caché:** Almacena temporalmente las IPs consultadas para evitar retrasos si un jugador se reconecta rápidamente.

---

### ⚙️ Configuración Rápida
Edita el `config.yml` para ajustar:
*   `entrada`: Plantilla del mensaje de conexión (usa `{name}` y `{pais}`).
*   `salida`: Plantilla del mensaje de desconexión.
*   `tipo_mensajes`: Cambia entre 1, 2 o 3 según el estilo que prefieras.
*   Soporte completo para códigos de colores (ej. `§a`, `§c`, `§f`).

> **Autor:** Modded iTzDarkoPvP  
> **Versión:** 0.2  
> **Requisito:** Ninguno (funciona nativo). ¡Solo instala y reinicia!
