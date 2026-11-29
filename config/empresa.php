<?php

/*
Datos de la empresa
Todas las vistas van a leer estos valores con config('empresa.telefono') EJEMPLO
Si cambia el teléfono o el correo, se cambia aquí y se actualiza en todo
el sitio (topbar, footer, contacto). Los valores son de EJEMPLO.
*/

return [
    'nombre'    => 'INDUMAX Industrial',
    'slogan'    => 'Mantenimiento de maquinaria industrial',
    'telefono'  => '+504 2550-1234',
    'whatsapp'  => '50425501234',          // solo numeros con codigo de pais
    'correo'    => 'cotizaciones@indumax.hn',
    'direccion' => 'Zona Industrial, San Pedro Sula, Cortés, Honduras',
    'horario'   => 'Lunes a viernes: 7:30 a.m. a 5:00 p.m.',
];