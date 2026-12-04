<?php

return [

    'productos' => [

        [
            'id' => 1,
            'nombre' => 'Paracetamol',
            'marca' => 1,
            'precio' => 3500,
            'imagen' => 'img/productos/paracetamol-bayer.webp',
            'descripcion' => 'Analgésico y antifebril utilizado para aliviar dolores leves a moderados y reducir la fiebre.',
            'ranking' => '1',
            'categoria' => 1,
            'subcategoria' => 4,
            'destacado' => true,
            'activo' => true
        ],

        [
            'id' => 2,
            'nombre' => 'Protector solar',
            'marca' => 2,
            'precio' => 15000,
            'imagen' => 'img/productos/protector-solar-dermaglos.webp',
            'descripcion' => 'Protector solar para el cuidado diario de la piel frente a los rayos solares.',
            'ranking' => '2',
            'categoria' => 2,
            'subcategoria' => 5, 
            'destacado' => true,
            'activo' => true
        ],

        [
            'id' => 3,
            'nombre' => 'Desodorante Antitranspirante',
            'marca' => 3,
            'descripcion' => 'Desodorante antitranspirante que ayuda a controlar la transpiración y mantener una sensación de frescura durante el día.',
            'precio' => 4500,
            'imgen' => 'img/productos/rexona-desodorante.jpg',
            'ranking' => '3',
            'categoria' => 2,
            'subcategoria' =>6,
            'destacado' => false,
            'activo' => false
        ],
         [
            'id' => 4,
            'nombre' => 'Champoo Reconstrucción',
            'marca' => 4,
            'precio' => 5500,
            'imagen' => 'img/productos/champoo-dove.webp',
            'descripcion' => 'Shampoo diseñado para el cuidado del cabello dañado, aportando suavidad, brillo y ayudando a reducir el quiebre.',
            'ranking' => '4',
            'categoria' => 2,
            'subcategoria' => 7,
            'destacado' => false,
            'activo' => false
        ],
         [
            'id' => 5,
            'nombre' => 'Perfume para Hombre',
            'marca' => 5,
            'precio' => 15500,
            'imagen' => 'img/productos/perfume-carolina-herrera-hombre.avif',
             'descripcion' => 'Fragancia masculina elegante y sofisticada, ideal para ocasiones especiales y uso cotidiano.',
            'ranking' => '4',
            'categoria' => 3,
            'subcategoria' => 9,
            'destacado' => true,
            'activo' => true
        ],
         [
            'id' => 6,
            'nombre' => 'Actron Rapida Acción',
            'marca' => 1,
            'precio' => 4500,
            'imagen' => 'img/productos/actron-bayer.webp',
            'descripcion' => 'Medicamento a base de ibuprofeno indicado para el alivio del dolor, la inflamación y la fiebre.',
            'ranking' => '5',
            'categoria' => 1,
            'subcategoria' => 4,
            'destacado' => true,
            'activo' => true
        ],
       [   
            'id' => 7,
            'nombre' => 'Crema Hidratación Diaria',
            'marca' => 2,
            'precio' => 4500,
            'imagen' =>'img/productos/crema-hidratacion.webp',
            'descripcion' => 'Crema de uso diario que ayuda a mantener la piel hidratada, suave y protegida de la resequedad.',
            'ranking' => '5',
            'categoria' => 2,
            'subcategoria' => 8,
            'destacado' => true,
            'activo' => true
        ],
      [
            'id' => 8,
            'nombre' => 'Perfume Intenso',
            'marca' => 6,
            'precio' => 4500,
            'imagen' => 'img/productos/perfume-intenso.jpg',
            'descripcion' => 'Fragancia masculina de carácter intenso y sofisticado, ideal para quienes buscan un aroma con personalidad.',
            'ranking' => '3',
            'categoria' => 3,
            'subcategoria' => 9,
            'destacado' => true,
            'activo' => true
        ]

    ],


'categorias' => [

    [
        'id' => 1,
        'nombre' => 'Medicamentos',
        'padre_id' => null,
        'activo' => true
    ],
    [
        'id' => 2,
        'nombre' => 'Cuidado Personal',
        'padre_id' => null,
        'activo' => true
    ],
    [
        'id' => 3,
        'nombre' => 'Perfumes',
        'padre_id' => null,
        'activo' => true
    ],
    [
        'id' => 4,
        'nombre' => 'Analgésicos',
        'padre_id' => 1,
        'activo' => true
    ],
    [
        'id' => 5,
        'nombre' => 'Proteccion solar',
        'padre_id' => 2,
        'activo' => true
    ],
    [
        'id' => 6,
        'nombre' => 'Antitranspirante',
        'padre_id' => 2,
        'activo' => true
    ],
    [
        'id' => 7,
        'nombre' => 'Champoo',
        'padre_id' => 2,
        'activo' => true
    ],
    [
        'id' => 8,
        'nombre' => 'Hidratante',
        'padre_id' => 2,
        'activo' => true
    ],
    [
        'id' => 9,
        'nombre' => 'hombre',
        'padre_id' => 3,
        'activo' => true
    ]

],
 'marcas' => [

        [
            'id' => 1,
            'nombre' => 'Bayer',
            'activo' => true
        ],

        [
            'id' => 2,
            'nombre' => 'Dermaglós',
            'activo' => true
        ],

        [
            'id' => 3,
            'nombre' => 'Rexona',
            'activo' => true
        ],

        [
            'id' => 4,
            'nombre' => 'Dove',
            'activo' => true
        ],

        [
            'id' => 5,
            'nombre' => 'Carolina Herrera',
            'activo' => true
        ],

        [
            'id' => 6,
            'nombre' => 'Dolce Gabbana',
            'activo' => true
        ]

    ],
'comentarios' => [

    [
        'id' => 1,
        'producto_id' => 1,
        'comentario' => 'Muy buen producto.',
        'ranking' => 5,
        'fecha' => '2026-11-25',
        'activo' => true
    ],

    [
        'id' => 2,
        'producto_id' => 2,
        'comentario' => 'Excelente calidad, lo recomiendo.',
        'ranking' => 4,
        'fecha' => '2026-11-26',
        'activo' => true
    ],

    [
        'id' => 3,
        'producto_id' => 3,
        'comentario' => 'No cumplió con mis expectativas.',
        'ranking' => 2,
        'fecha' => '2026-11-27',
        'activo' => false
    ],

    [
        'id' => 4,
        'producto_id' => 5,
        'comentario' => 'Muy buena fragancia.',
        'ranking' => 5,
        'fecha' => '2026-11-28',
        'activo' => true
    ],

    [
        'id' => 5,
        'producto_id' => 2,
        'comentario' => 'Buena relación entre precio y calidad.',
        'ranking' => 4,
        'fecha' => '2026-11-29',
        'activo' => false
    ],

    [
        'id' => 6,
        'producto_id' => 8,
        'comentario' => 'Me gustó mucho el aroma.',
        'ranking' => 5,
        'fecha' => '2026-11-30',
        'activo' => true
    ]

],
'usuarios' => [

    [
        'id' => 1,
        'nombre' => 'Administrador',
        'email' => 'admin@cityfarmac.example',
        'perfil' => 1,
        'activo' => true
    ],

    [
        'id' => 2,
        'nombre' => 'Juan Pérez',
        'email' => 'juan@example.com',
        'perfil' => 2,
        'activo' => true
    ],

    [
        'id' => 3,
        'nombre' => 'María López',
        'email' => 'maria@example.com',
        'perfil' => 2,
        'activo' => true
    ],

    [
        'id' => 4,
        'nombre' => 'Carlos Gómez',
        'email' => 'carlos@example.com',
        'perfil' => 2,
        'activo' => false
    ]

],

'perfiles' => [
 [
        'id' => 1,
        'nombre' => 'Administrador',
        'permisos' => [1, 2, 3, 4, 5, 6, 7],
        'activo' => true
    ],

    [
        'id' => 2,
        'nombre' => 'Cliente',
        'permisos' => [],
        'activo' => true
    ]

],

'permisos' => [

    [
        'id' => 1,
        'nombre' => 'Dashboard',
        'seccion' => 'dashboard'
    ],

    [
        'id' => 2,
        'nombre' => 'Productos',
        'seccion' => 'productos'
    ],

    [
        'id' => 3,
        'nombre' => 'Categorías',
        'seccion' => 'categorias'
    ],

    [
        'id' => 4,
        'nombre' => 'Marcas',
        'seccion' => 'marcas'
    ],

    [
        'id' => 5,
        'nombre' => 'Comentarios',
        'seccion' => 'comentarios'
    ],

    [
        'id' => 6,
        'nombre' => 'Usuarios',
        'seccion' => 'usuarios'
    ],

    [
        'id' => 7,
        'nombre' => 'Perfiles',
        'seccion' => 'perfiles'
    ]
]
];