// Datos de productos
const productos = [
    {
        id: 1,
        nombre: "Smartphone Samsung Galaxy A54",
        precio: "$299.99",
        descripcion: "Teléfono inteligente con pantalla Super AMOLED de 6.4 pulgadas, 128GB de almacenamiento y cámara triple de 50MP.",
        imagen: "producto1.jpg"
    },
    {
        id: 2,
        nombre: "Auriculares Inalámbricos Sony",
        precio: "$89.99",
        descripcion: "Auriculares con cancelación de ruido, batería de hasta 30 horas y calidad de sonido excepcional.",
        imagen: "producto2.jpg"
    },
    {
        id: 3,
        nombre: "Tablet Lenovo Tab M10",
        precio: "$199.99",
        descripcion: "Tablet de 10.1 pulgadas, perfecta para entretenimiento y productividad con 64GB de almacenamiento.",
        imagen: "producto3.jpg"
    },
    {
        id: 4,
        nombre: "Smartwatch Amazfit GTS 4",
        precio: "$149.99",
        descripcion: "Reloj inteligente con GPS integrado, monitoreo de frecuencia cardíaca y batería de hasta 7 días.",
        imagen: "producto4.jpg"
    },
    {
        id: 5,
        nombre: "Cargador Rápido Universal",
        precio: "$24.99",
        descripcion: "Cargador rápido de 30W compatible con la mayoría de dispositivos móviles.",
        imagen: "producto5.jpg"
    },
    {
        id: 6,
        nombre: "Altavoz Bluetooth JBL Flip 5",
        precio: "$119.99",
        descripcion: "Altavoz portátil resistente al agua con sonido potente y batería de 12 horas.",
        imagen: "producto6.jpg"
    }
];

// Datos de servicios
const servicios = [
    {
        id: 1,
        titulo: "Reparación de Smartphones",
        descripcion: "Reparamos todo tipo de smartphones: cambio de pantallas, baterías, módulos de carga, y más.",
        tipo: "video",
        media: "https://www.youtube.com/embed/ejemplo1"
    },
    {
        id: 2,
        titulo: "Mantenimiento de Computadoras",
        descripcion: "Limpieza interna, actualización de componentes, instalación de software y optimización del sistema.",
        tipo: "video",
        media: "https://www.youtube.com/embed/ejemplo2"
    },
    {
        id: 3,
        titulo: "Reparación de Consolas de Videojuegos",
        descripcion: "Especialistas en reparación de PlayStation, Xbox y Nintendo Switch.",
        tipo: "imagen",
        media: "servicio3.jpg"
    },
    {
        id: 4,
        titulo: "Instalación de Sistemas de Seguridad",
        descripcion: "Instalamos cámaras de seguridad, alarmas y sistemas de vigilancia para tu hogar o negocio.",
        tipo: "imagen",
        media: "servicio4.jpg"
    }
];

// Cargar productos en la página
function cargarProductos() {
    const productosGrid = document.querySelector('.products-grid');
    
    productos.forEach(producto => {
        const productCard = document.createElement('div');
        productCard.className = 'product-card';
        
        productCard.innerHTML = `
            <div class="product-image">
                <i class="fas fa-mobile-alt"></i>
            </div>
            <div class="product-info">
                <h3>${producto.nombre}</h3>
                <div class="product-price">${producto.precio}</div>
                <p class="product-description">${producto.descripcion}</p>
                <a href="https://wa.me/1234567890?text=Hola,%20me%20interesa%20el%20producto:%20${encodeURIComponent(producto.nombre)}" 
                   class="btn" target="_blank">
                    Comprar por WhatsApp
                </a>
            </div>
        `;
        
        productosGrid.appendChild(productCard);
    });
}

// Cargar servicios en la página
function cargarServicios() {
    const serviciosGrid = document.querySelector('.services-grid');
    
    servicios.forEach(servicio => {
        const serviceCard = document.createElement('div');
        serviceCard.className = 'service-card';
        
        let mediaContent = '';
        if (servicio.tipo === 'video') {
            mediaContent = `
                <div class="service-media">
                    <iframe src="${servicio.media}" frameborder="0" allowfullscreen></iframe>
                </div>
            `;
        } else {
            mediaContent = `
                <div class="service-media">
                    <img src="${servicio.media}" alt="${servicio.titulo}">
                </div>
            `;
        }
        
        serviceCard.innerHTML = `
            <div class="service-icon">
                <i class="fas fa-tools"></i>
            </div>
            <h3>${servicio.titulo}</h3>
            <p>${servicio.descripcion}</p>
            ${mediaContent}
        `;
        
        serviciosGrid.appendChild(serviceCard);
    });
}

// Menú hamburguesa para móviles
function setupMenuMobile() {
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('active');
        navMenu.classList.toggle('active');
    });
    
    // Cerrar menú al hacer clic en un enlace
    document.querySelectorAll('.nav-menu a').forEach(link => {
        link.addEventListener('click', () => {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
        });
    });
}

// Formulario de contacto - Opción 1: Envío por correo
function setupContactForm() {
    const contactForm = document.getElementById('contactForm');
    
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Obtener datos del formulario
        const nombre = document.querySelector('input[name="nombre"]').value;
        const email = document.querySelector('input[name="email"]').value;
        const mensaje = document.querySelector('textarea[name="mensaje"]').value;
        
        // Validar campos
        if (!nombre || !email || !mensaje) {
            alert('Por favor, completa todos los campos del formulario.');
            return;
        }
        
        // Preparar datos para el correo
        const subject = `Nuevo mensaje de ${nombre} - Electrofix`;
        const body = `Nombre: ${nombre}%0AEmail: ${email}%0A%0AMensaje:%0A${mensaje}`;
        
        // Reemplaza con el email real de Electrofix
        const emailDestino = 'jeffersondiazlozanoxd@gmail.com';
        
        // Abrir cliente de correo
        window.location.href = `mailto:${emailDestino}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
        
        // Mensaje de confirmación
        alert('¡Gracias por tu mensaje! Se abrirá tu cliente de correo para enviarnos tu consulta. Por favor, completa el envío desde tu aplicación de email.');
        
        // Limpiar formulario
        contactForm.reset();
    });
}

// Inicialización cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    cargarProductos();
    cargarServicios();
    setupMenuMobile();
    setupContactForm();
});