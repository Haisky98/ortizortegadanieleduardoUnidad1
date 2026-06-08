<nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a id="bd_home" href="javascript:;">Home</a></li>
    <li class="breadcrumb-item active" aria-current="page">Mapa de sitio</li>
  </ol>
</nav>


    <div class="mapa-conceptual">
        <!-- ========== SECCIÓN PRINCIPAL ========== -->
        <div class="seccion-principal">
            <div class="etiqueta-jerarquia">🏠 Sección Principal</div>
            <div class="nodo-principal">
                <a class="icono-inicio" id="mapa_home" href="javascript:;">🏠</a>
                <div>Inicio</div>
                <div class="small-text">Raíz del sitio</div>
            </div>
        </div>
        
        <div class="linea-conectora"></div>
        
        <!-- ========== SECCIONES SECUNDARIAS ========== -->
        <div class="ramas">
            
            <!-- Sección Secundaria 1: Acceso Público -->
            <div class="grupo seccion-secundaria">
                <div class="etiqueta-jerarquia">📂 Sección Secundaria</div>
                <div class="sub-titulo">
                    <span class="badge bg-secondary">🌐</span> Acceso Público
                </div>
                <div class="grupo-nodos">
                    <!-- Elementos Adicionales -->
                    <div class="elemento-adicional">
                        <div class="etiqueta-jerarquia pequena">🔗 Elemento Adicional</div>
                        <a href="../actions/logout.php" class="nodo nodo-warning">
                            <div class="nodo-icono">🔐</div>
                            <div class="nodo-contenido">
                                <div class="nodo-titulo">Cerrar Sesión</div>
                                <div class="nodo-descripcion">Se desconectará tu sesión</div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="elemento-adicional">
                        <div class="etiqueta-jerarquia pequena">🔗 Elemento Adicional</div>
                        <a href="../actions/logout.php" class="nodo nodo-warning">
                            <div class="nodo-icono">📝</div>
                            <div class="nodo-contenido">
                                <div class="nodo-titulo">Registro</div>
                                <div class="nodo-descripcion">Crear nueva cuenta</div>
                                <div class="nodo-descripcion">Se desconectará tu sesión</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sección Secundaria 2: Zona Usuario -->
            <div class="grupo seccion-secundaria">
                <div class="etiqueta-jerarquia">📂 Sección Secundaria</div>
                <div class="sub-titulo">
                    <span class="badge bg-primary">👤</span> Zona Usuario
                </div>
                <div class="grupo-nodos">
                    <div class="elemento-adicional">
                        <div class="etiqueta-jerarquia pequena">🔗 Elemento Adicional</div>
                        <a id="mapa_lista_usuarios" href="javascript:;" class="nodo nodo-primary">
                            <div class="nodo-icono">📊</div>
                            <div class="nodo-contenido">
                                <div class="nodo-titulo">Panel</div>
                                <div class="nodo-descripcion">Usuarios registrados</div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="elemento-adicional">
                        <div class="etiqueta-jerarquia pequena">🔗 Elemento Adicional</div>
                        <a id="mapa_perfil_usuario" href="javascript:;" class="nodo nodo-primary">
                            <div class="nodo-icono">👤</div>
                            <div class="nodo-contenido">
                                <div class="nodo-titulo">Mi Perfil</div>
                                <div class="nodo-descripcion">Configura tu cuenta</div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="elemento-adicional">
                        <div class="etiqueta-jerarquia pequena">🔗 Elemento Adicional</div>
                        <a id="mapa_buzon" href="javascript:;" class="nodo nodo-primary">
                            <div class="nodo-icono">✉️</div>
                            <div class="nodo-contenido">
                                <div class="nodo-titulo">Buzón</div>
                                <div class="nodo-descripcion">Mensajes recibidos</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sección Secundaria 3: Soporte -->
            <div class="grupo seccion-secundaria">
                <div class="etiqueta-jerarquia">📂 Sección Secundaria</div>
                <div class="sub-titulo">
                    <span class="badge bg-success">💬</span> Soporte
                </div>
                <div class="grupo-nodos">
                    <div class="elemento-adicional">
                        <div class="etiqueta-jerarquia pequena">🔗 Elemento Adicional</div>
                        <a id="mapa_ayuda" href="javascript:;" class="nodo nodo-success">
                            <div class="nodo-icono">❓</div>
                            <div class="nodo-contenido">
                                <div class="nodo-titulo">Ayuda</div>
                                <div class="nodo-descripcion">Preguntas frecuentes</div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="elemento-adicional">
                        <div class="etiqueta-jerarquia pequena">🔗 Elemento Adicional</div>
                        <a id="mapa_chat" href="javascript:;" class="nodo nodo-success">
                            <div class="nodo-icono">💬</div>
                            <div class="nodo-contenido">
                                <div class="nodo-titulo">Chat</div>
                                <div class="nodo-descripcion">Soporte en vivo</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Estilos de jerarquía */
    .leyenda {
        border-left: 4px solid #667eea;
    }
    
    .badge-legend {
        width: 30px;
        height: 20px;
        border-radius: 4px;
    }
    
    .principal-legend {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 2px 5px rgba(102,126,234,0.3);
    }
    
    .secundaria-legend {
        background: #0d6efd;
        opacity: 0.8;
    }
    
    .adicional-legend {
        background: #6c757d;
        opacity: 0.6;
    }
    
    /* Etiquetas de jerarquía */
    .etiqueta-jerarquia {
        font-size: 0.7rem;
        font-weight: bold;
        background: #f8f9fa;
        display: inline-block;
        padding: 2px 8px;
        border-radius: 12px;
        margin-bottom: 6px;
        color: #495057;
        border: 1px solid #dee2e6;
    }
    
    .etiqueta-jerarquia.pequena {
        font-size: 0.65rem;
        padding: 1px 6px;
        margin-bottom: 4px;
        background: #e9ecef;
    }
    
    /* Sección Principal */
    .seccion-principal {
        text-align: center;
        position: relative;
    }
    
    .seccion-principal .etiqueta-jerarquia {
        background: linear-gradient(135deg, #667eea20, #764ba220);
        border-color: #667eea;
        color: #667eea;
        font-weight: bold;
    }
    
    /* Sección Secundaria */
    .seccion-secundaria {
        position: relative;
        padding: 15px;
        border-radius: 16px;
        background: #f8f9fa;
        transition: all 0.3s ease;
    }
    
    .seccion-secundaria .etiqueta-jerarquia {
        background: #0d6efd20;
        border-color: #0d6efd;
        color: #0d6efd;
    }
    
    /* Elemento Adicional */
    .elemento-adicional {
        position: relative;
        margin-bottom: 8px;
    }
    
    /* Nodo principal */
    .nodo-principal {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 40px;
        border-radius: 20px;
        font-size: 1.5rem;
        font-weight: bold;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
        min-width: 180px;
    }
    
    .nodo-principal:hover {
        transform: translateY(-5px);
    }
    
    .icono-inicio {
        font-size: 2rem;
        margin-bottom: 5px;
    }
    
    .small-text {
        font-size: 0.7rem;
        opacity: 0.9;
        font-weight: normal;
        margin-top: 5px;
    }
    
    /* Línea conectora */
    .linea-conectora {
        width: 2px;
        height: 40px;
        background: linear-gradient(to bottom, #667eea, #c3cfe2);
        margin: 10px 0;
    }
    
    /* Contenedor de ramas */
    .ramas {
        display: flex;
        justify-content: center;
        gap: 40px;
        flex-wrap: wrap;
        margin-top: 20px;
    }
    
    /* Grupos */
    .grupo {
        display: flex;
        flex-direction: column;
        align-items: center;
        min-width: 240px;
    }
    
    .sub-titulo {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 20px;
        text-align: center;
    }
    
    .badge {
        padding: 8px 12px;
        font-size: 0.85rem;
    }
    
    .grupo-nodos {
        display: flex;
        flex-direction: column;
        gap: 15px;
        width: 100%;
    }
    
    /* Estilos de nodos */
    .nodo {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 18px;
        background: white;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e0e0e0;
    }
    
    .nodo:hover {
        transform: translateX(5px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.12);
    }
    
    .nodo-icono {
        font-size: 1.5rem;
        min-width: 35px;
        text-align: center;
    }
    
    .nodo-contenido {
        flex: 1;
    }
    
    .nodo-titulo {
        font-weight: 700;
        font-size: 1rem;
        margin-bottom: 4px;
    }
    
    .nodo-descripcion {
        font-size: 0.75rem;
        color: #6c757d;
    }
    
    /* Variantes de color */
    .nodo-warning:hover {
        background: linear-gradient(135deg, #fff3e0 0%, #ffe8cc 100%);
        border-color: #ffc107;
    }
    .nodo-warning .nodo-titulo { color: #ff8c00; }
    
    .nodo-info:hover {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdef5 100%);
        border-color: #17a2b8;
    }
    .nodo-info .nodo-titulo { color: #17a2b8; }
    
    .nodo-primary:hover {
        background: linear-gradient(135deg, #e8eaf6 0%, #c5cae9 100%);
        border-color: #667eea;
    }
    .nodo-primary .nodo-titulo { color: #5c6bc0; }
    
    .nodo-success:hover {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-color: #4caf50;
    }
    .nodo-success .nodo-titulo { color: #388e3c; }
    
    /* Responsive */
    @media (max-width: 768px) {
        .ramas {
            gap: 25px;
        }
        
        .nodo {
            padding: 10px 15px;
        }
        
        .nodo-icono {
            font-size: 1.2rem;
            min-width: 30px;
        }
        
        .nodo-titulo {
            font-size: 0.9rem;
        }
        
        .seccion-secundaria {
            padding: 10px;
        }
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">