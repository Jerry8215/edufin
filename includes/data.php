<?php
/**
 * Contenido financiero de la aplicación (estructurado como datos).
 * Mantener el contenido aquí facilita su edición sin tocar la lógica.
 */

/* ============================================================
 * 1. TEST DE EDUCACIÓN FINANCIERA (10 preguntas)
 * Cada pregunta tiene opciones y el índice de la respuesta correcta.
 * ============================================================ */
function test_preguntas(): array
{
    return [
        [
            'pregunta' => '¿Qué es el interés compuesto?',
            'opciones' => [
                'El interés que se paga solo sobre el capital inicial',
                'El interés que se calcula sobre el capital y sobre los intereses ya generados',
                'Un impuesto que cobra el banco por mantener tu cuenta',
                'Una comisión por retirar dinero antes de tiempo',
            ],
            'correcta' => 1,
        ],
        [
            'pregunta' => '¿Cómo afecta la inflación a tus ahorros si los guardas en efectivo?',
            'opciones' => [
                'Aumenta su poder de compra con el tiempo',
                'No tiene ningún efecto sobre el dinero',
                'Reduce su poder de compra con el tiempo',
                'Genera intereses automáticamente',
            ],
            'correcta' => 2,
        ],
        [
            'pregunta' => '¿Qué significa "diversificar" una inversión?',
            'opciones' => [
                'Invertir todo el dinero en un solo activo muy seguro',
                'Repartir el dinero en distintos activos para reducir el riesgo',
                'Cambiar de banco cada año',
                'Invertir únicamente en criptomonedas',
            ],
            'correcta' => 1,
        ],
        [
            'pregunta' => '¿Qué representa una acción?',
            'opciones' => [
                'Un préstamo que le haces a una empresa',
                'Una parte de propiedad de una empresa',
                'Un seguro contra pérdidas',
                'Un certificado de ahorro del Estado',
            ],
            'correcta' => 1,
        ],
        [
            'pregunta' => '¿Qué es un bono?',
            'opciones' => [
                'Una participación en las ganancias de una empresa',
                'Un instrumento de deuda: prestas dinero a cambio de intereses',
                'Una cuenta de ahorros con tarjeta',
                'Una criptomoneda emitida por un gobierno',
            ],
            'correcta' => 1,
        ],
        [
            'pregunta' => 'En general, ¿cuál es la relación entre riesgo y rentabilidad?',
            'opciones' => [
                'A mayor riesgo, menor rentabilidad esperada',
                'No existe ninguna relación entre ambos',
                'A mayor rentabilidad esperada, normalmente mayor riesgo',
                'El riesgo solo afecta a las cuentas de ahorro',
            ],
            'correcta' => 2,
        ],
        [
            'pregunta' => '¿Para qué sirve un fondo de emergencia?',
            'opciones' => [
                'Para invertir en activos de alto riesgo',
                'Para cubrir gastos imprevistos sin endeudarse',
                'Para pagar las cuotas de una tarjeta de crédito de lujo',
                'Para especular en el mercado de divisas',
            ],
            'correcta' => 1,
        ],
        [
            'pregunta' => '¿Qué es la liquidez de un activo?',
            'opciones' => [
                'La facilidad para convertirlo en efectivo sin perder valor',
                'La cantidad de impuestos que paga',
                'El número de años que dura la inversión',
                'El color del billete en que se invierte',
            ],
            'correcta' => 0,
        ],
        [
            'pregunta' => '¿Qué es un presupuesto personal?',
            'opciones' => [
                'Una lista de deseos de compras',
                'Un plan que organiza tus ingresos y gastos',
                'El saldo total de tu cuenta bancaria',
                'Un préstamo a corto plazo',
            ],
            'correcta' => 1,
        ],
        [
            'pregunta' => '¿Qué indica la Tasa Efectiva Anual (TEA)?',
            'opciones' => [
                'El costo o rendimiento real de un producto financiero en un año',
                'La cantidad de cajeros de un banco',
                'El número de cuotas de un crédito',
                'Un descuento por pago puntual',
            ],
            'correcta' => 0,
        ],
    ];
}

/**
 * Clasifica el puntaje del test (sobre 10) en un nivel.
 */
function test_clasificar(int $aciertos, int $total): array
{
    $pct = $total > 0 ? ($aciertos / $total) * 100 : 0;
    if ($pct >= 80) {
        $nivel = 'Avanzado';
        $msg   = '¡Excelente! Dominas los conceptos clave de finanzas personales e inversión.';
    } elseif ($pct >= 50) {
        $nivel = 'Intermedio';
        $msg   = 'Buen trabajo. Tienes bases sólidas, pero aún hay conceptos por reforzar.';
    } else {
        $nivel = 'Básico';
        $msg   = 'Es un buen punto de partida. Revisa la sección educativa para fortalecer tus bases.';
    }
    return ['nivel' => $nivel, 'pct' => round($pct), 'mensaje' => $msg];
}

/* ============================================================
 * 2. CUESTIONARIO DE PERFIL DE RIESGO
 * Cada opción suma puntos; el total define el perfil.
 * ============================================================ */
function riesgo_preguntas(): array
{
    return [
        [
            'pregunta' => '¿Cuál es tu horizonte de inversión (cuánto tiempo dejarías el dinero invertido)?',
            'opciones' => [
                ['texto' => 'Menos de 1 año', 'puntos' => 1],
                ['texto' => 'Entre 1 y 3 años', 'puntos' => 2],
                ['texto' => 'Entre 3 y 5 años', 'puntos' => 3],
                ['texto' => 'Más de 5 años', 'puntos' => 4],
            ],
        ],
        [
            'pregunta' => 'Si tu inversión perdiera 20% de su valor en un mes, ¿qué harías?',
            'opciones' => [
                ['texto' => 'Vendería todo de inmediato', 'puntos' => 1],
                ['texto' => 'Vendería una parte', 'puntos' => 2],
                ['texto' => 'Mantendría la inversión sin cambios', 'puntos' => 3],
                ['texto' => 'Compraría más aprovechando el precio bajo', 'puntos' => 4],
            ],
        ],
        [
            'pregunta' => '¿Cuál es tu objetivo principal al invertir?',
            'opciones' => [
                ['texto' => 'Proteger mi dinero, sin perder', 'puntos' => 1],
                ['texto' => 'Crecer poco a poco con seguridad', 'puntos' => 2],
                ['texto' => 'Equilibrar crecimiento y seguridad', 'puntos' => 3],
                ['texto' => 'Maximizar ganancias aunque haya riesgo', 'puntos' => 4],
            ],
        ],
        [
            'pregunta' => '¿Qué experiencia tienes invirtiendo?',
            'opciones' => [
                ['texto' => 'Ninguna', 'puntos' => 1],
                ['texto' => 'Solo cuentas de ahorro o pólizas', 'puntos' => 2],
                ['texto' => 'He invertido en fondos o bonos', 'puntos' => 3],
                ['texto' => 'He invertido en acciones o criptomonedas', 'puntos' => 4],
            ],
        ],
        [
            'pregunta' => '¿Qué tan estables son tus ingresos como estudiante?',
            'opciones' => [
                ['texto' => 'Muy inestables / dependo de terceros', 'puntos' => 1],
                ['texto' => 'Variables (trabajos ocasionales)', 'puntos' => 2],
                ['texto' => 'Estables (medio tiempo / mesada fija)', 'puntos' => 3],
                ['texto' => 'Muy estables (empleo fijo)', 'puntos' => 4],
            ],
        ],
        [
            'pregunta' => '¿Qué porcentaje de tus ingresos podrías invertir sin afectar tus gastos?',
            'opciones' => [
                ['texto' => 'Menos del 5%', 'puntos' => 1],
                ['texto' => 'Entre 5% y 10%', 'puntos' => 2],
                ['texto' => 'Entre 10% y 20%', 'puntos' => 3],
                ['texto' => 'Más del 20%', 'puntos' => 4],
            ],
        ],
        [
            'pregunta' => '¿Con cuál frase te identificas más?',
            'opciones' => [
                ['texto' => '"Prefiero dormir tranquilo aunque gane poco"', 'puntos' => 1],
                ['texto' => '"Acepto algo de riesgo por un poco más de ganancia"', 'puntos' => 2],
                ['texto' => '"Busco buen crecimiento y tolero las caídas"', 'puntos' => 3],
                ['texto' => '"El riesgo es parte del juego, busco la máxima ganancia"', 'puntos' => 4],
            ],
        ],
    ];
}

/**
 * Clasifica el puntaje de riesgo en un perfil.
 * 7 preguntas x máx 4 puntos = 28 puntos máximos.
 */
function riesgo_clasificar(int $puntos): array
{
    if ($puntos <= 13) {
        return [
            'perfil'  => 'Conservador',
            'color'   => '#0ea5a4',
            'mensaje' => 'Priorizas la seguridad de tu capital por encima de la rentabilidad. '
                       . 'Te convienen instrumentos estables y de bajo riesgo.',
        ];
    }
    if ($puntos <= 21) {
        return [
            'perfil'  => 'Moderado',
            'color'   => '#f59e0b',
            'mensaje' => 'Buscas un equilibrio entre seguridad y crecimiento. '
                       . 'Combinas instrumentos estables con algo de renta variable.',
        ];
    }
    return [
        'perfil'  => 'Agresivo',
        'color'   => '#ef4444',
        'mensaje' => 'Toleras la volatilidad a cambio de un mayor potencial de rentabilidad. '
                   . 'Te interesa la renta variable y activos de mayor riesgo.',
    ];
}

/* ============================================================
 * 3. ALTERNATIVAS DE INVERSIÓN (para el simulador)
 * Tasas anuales estimadas (referenciales, contexto Ecuador).
 * 'riesgo' nivel 1 (muy bajo) a 5 (muy alto).
 * ============================================================ */
function inversion_alternativas(): array
{
    return [
        'ahorros' => [
            'nombre' => 'Cuenta de ahorros',
            'tasa'   => 0.015,
            'riesgo' => 1,
            'color'  => '#0ea5a4',
            'desc'   => 'Máxima liquidez y seguridad, rentabilidad muy baja.',
        ],
        'poliza' => [
            'nombre' => 'Depósito a plazo fijo (Póliza)',
            'tasa'   => 0.075,
            'riesgo' => 2,
            'color'  => '#22c55e',
            'desc'   => 'Tasa fija conocida, dinero inmovilizado por un plazo.',
        ],
        'bonos' => [
            'nombre' => 'Bonos del Estado',
            'tasa'   => 0.085,
            'riesgo' => 2,
            'color'  => '#3b82f6',
            'desc'   => 'Préstamo al Estado a cambio de intereses periódicos.',
        ],
        'fondo' => [
            'nombre' => 'Fondo de inversión mixto',
            'tasa'   => 0.095,
            'riesgo' => 3,
            'color'  => '#8b5cf6',
            'desc'   => 'Cartera diversificada gestionada por profesionales.',
        ],
        'acciones' => [
            'nombre' => 'Acciones / ETF',
            'tasa'   => 0.12,
            'riesgo' => 4,
            'color'  => '#f59e0b',
            'desc'   => 'Participación en empresas; mayor potencial y volatilidad.',
        ],
        'cripto' => [
            'nombre' => 'Criptomonedas',
            'tasa'   => 0.18,
            'riesgo' => 5,
            'color'  => '#ef4444',
            'desc'   => 'Altísimo potencial y altísimo riesgo. Muy volátil.',
        ],
    ];
}

/**
 * Alternativas recomendadas según el perfil de riesgo.
 */
function inversion_recomendadas(string $perfil): array
{
    switch ($perfil) {
        case 'Conservador':
            return ['ahorros', 'poliza', 'bonos'];
        case 'Moderado':
            return ['poliza', 'bonos', 'fondo', 'acciones'];
        case 'Agresivo':
            return ['fondo', 'acciones', 'cripto'];
        default:
            return ['ahorros', 'poliza', 'bonos'];
    }
}

/* ============================================================
 * 4. MÓDULOS DE EDUCACIÓN FINANCIERA
 * ============================================================ */
function educacion_modulos(): array
{
    return [
        [
            'id'    => 'acciones',
            'icono' => '📈',
            'titulo'=> '¿Qué es una acción?',
            'resumen'=> 'Cómo funciona ser dueño de una parte de una empresa.',
            'contenido' => '<p>Una <strong>acción</strong> es una parte de la propiedad de una empresa. '
                . 'Cuando compras una acción, te conviertes en accionista y posees una fracción del negocio.</p>'
                . '<p>Ganas dinero de dos formas:</p><ul>'
                . '<li><strong>Plusvalía:</strong> si el precio de la acción sube y la vendes más cara.</li>'
                . '<li><strong>Dividendos:</strong> parte de las ganancias que la empresa reparte.</li></ul>'
                . '<p>Las acciones pueden ofrecer alta rentabilidad, pero su precio sube y baja (volatilidad), '
                . 'por lo que conllevan más riesgo que un ahorro tradicional.</p>',
        ],
        [
            'id'    => 'bonos',
            'icono' => '🏦',
            'titulo'=> '¿Qué es un bono?',
            'resumen'=> 'Prestar dinero a cambio de intereses.',
            'contenido' => '<p>Un <strong>bono</strong> es un instrumento de deuda. Al comprarlo, le prestas '
                . 'dinero a quien lo emite (un gobierno o una empresa) y a cambio recibes <em>intereses</em> '
                . 'periódicos y la devolución del capital al vencimiento.</p>'
                . '<p>Suelen ser más estables que las acciones, por eso son populares entre perfiles '
                . 'conservadores. Sin embargo, no están libres de riesgo: si el emisor no paga, pierdes tu dinero.</p>',
        ],
        [
            'id'    => 'diversificacion',
            'icono' => '🧺',
            'titulo'=> 'La importancia de la diversificación',
            'resumen'=> 'No pongas todos los huevos en una sola canasta.',
            'contenido' => '<p><strong>Diversificar</strong> significa repartir tu dinero en distintos activos '
                . '(acciones, bonos, fondos, etc.) en lugar de concentrarlo en uno solo.</p>'
                . '<p>El objetivo es <strong>reducir el riesgo</strong>: si una inversión va mal, las otras '
                . 'pueden compensar la pérdida. Es una de las estrategias más sólidas y recomendadas en finanzas.</p>'
                . '<blockquote>"No pongas todos los huevos en la misma canasta."</blockquote>',
        ],
        [
            'id'    => 'riesgo-rentabilidad',
            'icono' => '⚖️',
            'titulo'=> 'Riesgo y rentabilidad',
            'resumen'=> 'Por qué más ganancia suele significar más riesgo.',
            'contenido' => '<p>Existe una relación fundamental: <strong>a mayor rentabilidad esperada, '
                . 'mayor riesgo</strong>. No hay inversiones que ofrezcan grandes ganancias sin riesgo.</p>'
                . '<p>Tu <strong>perfil de riesgo</strong> (Conservador, Moderado o Agresivo) te ayuda a elegir '
                . 'inversiones acordes a tu tolerancia. Invertir por encima de tu tolerancia puede llevarte a '
                . 'tomar malas decisiones en momentos de pérdida.</p>',
        ],
        [
            'id'    => 'interes-compuesto',
            'icono' => '🪙',
            'titulo'=> 'El interés compuesto',
            'resumen'=> 'El "milagro" que hace crecer tu dinero con el tiempo.',
            'contenido' => '<p>El <strong>interés compuesto</strong> es ganar intereses sobre tus intereses. '
                . 'Cada período, el rendimiento se suma a tu capital y el siguiente cálculo se hace sobre un '
                . 'monto mayor.</p>'
                . '<p>Ejemplo: $1.000 al 10% anual durante 10 años no se convierten en $2.000, sino en '
                . '≈ <strong>$2.594</strong>. Cuanto más tiempo dejes crecer tu dinero, mayor es el efecto. '
                . 'Por eso empezar joven es una gran ventaja.</p>',
        ],
        [
            'id'    => 'presupuesto',
            'icono' => '🧾',
            'titulo'=> 'Presupuesto y fondo de emergencia',
            'resumen'=> 'La base antes de invertir: ordena tus finanzas.',
            'contenido' => '<p>Antes de invertir, organiza tus finanzas con un <strong>presupuesto</strong>: '
                . 'registra tus ingresos y gastos para saber cuánto puedes ahorrar.</p>'
                . '<p>Construye también un <strong>fondo de emergencia</strong> equivalente a 3–6 meses de gastos. '
                . 'Así, ante un imprevisto, no tendrás que vender tus inversiones ni endeudarte. '
                . 'Una buena regla es la <strong>50/30/20</strong>: 50% necesidades, 30% gustos, 20% ahorro/inversión.</p>',
        ],
    ];
}
