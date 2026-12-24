<?php
/**
 * Guides, /guias/{slug}. Shared by three lane-2 phases, each adding only its
 * own keys inside its own block: /* == B2 == *\/ (compra, precios),
 * /* == B4 == *\/ (reparacion), /* == B5 == *\/ (tramites). Comparisons are
 * NOT here: they live in content/comparativas.php.
 *
 * Key: the slug (the Node app's slug when the guide is ported, D2).
 *
 *   group            string   'compra' | 'precios' | 'reparacion' | 'tramites'
 *   title            string   the guide's name — breadcrumb and hub card
 *   navLabel         string   short label for the /guias hub
 *   seoTitle         string   <title>, <= 60 chars (suffix added only if it fits)
 *   metaDescription  string   120–160 chars, unique site-wide
 *   query            string   the search it answers ("mi moto no arranca")
 *   published        string   YYYY-MM-DD
 *   updated          string   YYYY-MM-DD — "Actualizado el", Article, sitemap lastmod
 *   hero             array    ['h1' => …, 'lead' => …]
 *   intro            blocks   before the first section (lib/render.php render_blocks():
 *                             paragraphs with [link](/ruta) and **bold**, list, ol,
 *                             note, table, ['fact' => hecho], ['price' => hecho],
 *                             ['verify' => 'qué y dónde'])
 *   sections         array    [['h2' => …, 'id' => …, 'body' => blocks], …] — the
 *                             TOC lists every section with an id that rendered
 *   faq              array    [['q' => …, 'a' => …], …] → FAQPage
 *   links            array    [['path' => '/motos/honda', 'label' => …], …] — "Seguí leyendo"
 *   related          string[] sibling guide slugs (cards at the foot)
 *   quiz             ?string  id in content/quiz.php (B5's exam guide)
 *   sources          array    [['label','url','accessed'], …] listed under "Fuentes"
 *
 * Gate: >= 600 rendered words AND >= 2 internal links (anywhere in the body:
 * inline links, links[], related[]).
 */

declare(strict_types=1);

return [
    /* == B2 == */
    '125-150-o-200-cc-cual-elegir' => [
        'group'           => 'compra',
        'title'           => '125, 150 o 200 cc: cuál te sirve',
        'navLabel'        => '125, 150 o 200 cc: cuál te sirve',
        'seoTitle'        => '125, 150 o 200 cc: cuál te sirve',
        'metaDescription' => '125, 150 o 200 cc: cómo elegir la cilindrada de tu moto según el uso, el consumo, el precio y el registro. Criterios claros, sin vueltas.',
        'query'           => 'que cilindrada de moto elegir',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => '125, 150 o 200 cc: cuál te sirve', 'lead' => 'Cómo elegir la cilindrada según para qué vas a usar la moto: ciudad, ruta, dos personas, carga, consumo, precio y el registro que necesitás.'],
        'intro'           => [
            'Si no sabés qué cilindrada de moto elegir, no estás solo: es lo primero que mirás en una moto, y no hay una que sea "la mejor". Hay una que te sirve para lo que vas a hacer todos los días. Esta guía no compara modelos: te da criterios para que decidas vos entre 125, 150 o 200 cc, y te dice qué confirmar antes de comprar.',
            'Los datos técnicos cambian de un modelo a otro aunque tengan la misma cilindrada. Por eso, cada vez que haga falta un número, te decimos dónde buscarlo: la ficha técnica del fabricante, el manual o el comercio.',
        ],
        'sections'        => [
            ['h2' => 'Qué cambia cuando sube la cilindrada', 'id' => 'que-cambia-cuando-sube-la-cilindrada', 'body' => [
            'En términos generales, más cilindrada significa más fuerza para acelerar y sostener velocidad, pero también una moto más pesada, más cara y que gasta más. No es una regla exacta: dos motos de 150 cc pueden ser muy distintas según el tipo de moto, el peso y cómo está armado el motor.',
            'Por eso conviene pensar primero en el uso y después en el número.',
            ]],
            ['h2' => 'Si la usás en la ciudad', 'id' => 'si-la-usas-en-la-ciudad', 'body' => [
            'Para ir y volver del trabajo, hacer mandados o moverte en el tránsito de Asunción y alrededores, lo que más pesa es que la moto sea liviana, fácil de estacionar y barata de mantener.',
            ['list' => [
                'Una moto chica te cansa menos en el tráfico de todos los días.',
                'Las motos tipo [cub](/motos/tipo/cub) y las [scooter](/motos/tipo/scooter) suelen estar pensadas para este uso. La cilindrada exacta varía según el modelo: fijate en la ficha de cada una.',
                'Si hacés delivery o muchos kilómetros por día, el consumo y el costo de los repuestos importan más que la potencia. Mirá también [qué moto conviene para trabajar](/guias/que-moto-conviene-para-trabajar).',
            ]],
            ]],
            ['h2' => 'Si salís a la ruta', 'id' => 'si-salis-a-la-ruta', 'body' => [
            'Si vas a hacer tramos largos entre ciudades, una moto con más cilindrada suele sostener mejor la velocidad sin ir exigida todo el tiempo, y te deja más margen para pasar a un camión.',
            ['list' => [
                'Las [motos naked](/motos/tipo/naked) de mediana cilindrada son una opción común para quien combina ciudad y ruta.',
                'Si vas a andar por caminos de tierra o empedrado, mirá las [motos enduro y cross](/motos/tipo/enduro-cross): la suspensión y las cubiertas importan tanto como el motor.',
                'Antes de salir a la ruta, respetá la señalización de velocidad de cada tramo y usá siempre el casco. Si tu moto no llega cómoda a la velocidad del tránsito de la ruta, es una señal de que te queda chica para ese uso.',
            ]],
            ]],
            ['h2' => 'Si van dos personas o llevás carga', 'id' => 'si-van-dos-personas-o-llevas-carga', 'body' => [
            'Con acompañante o con carga, la moto trabaja más: tarda más en arrancar, frena distinto y el motor va más exigido.',
            ['list' => [
                'Fijate en el manual o en la ficha técnica el peso máximo que admite la moto (piloto, acompañante y carga juntos). Si el comercio no lo tiene a mano, pedile que lo consulte con el representante de la marca.',
                'Si vas a llevar acompañante seguido, probá la moto con dos personas antes de comprar.',
                'Para carga pesada existen los [motocarros](/motos/tipo/motocarro-carga), que están pensados para eso.',
            ]],
            ]],
            ['h2' => 'El consumo', 'id' => 'el-consumo', 'body' => [
            'No te podemos dar un número confiable de consumo por cilindrada: depende del modelo, del estado del motor, de cómo manejás y de si vas en ciudad o en ruta. Pedí el consumo que declara el fabricante en la ficha técnica y preguntale al comercio o al vendedor cuánto gasta en el uso real. Tomalo como referencia, no como promesa.',
            ]],
            ['h2' => 'El precio y los costos fijos', 'id' => 'el-precio-y-los-costos-fijos', 'body' => [
            'La cilindrada influye en el precio de la moto, pero también en lo que pagás después.',
            ['list' => [
                '**Precio de compra:** comparalo entre motos de la misma cilindrada y del mismo tipo, no contra un número que escuchaste.',
                '**Habilitación municipal:** es un pago anual en la municipalidad. Antes de comprar, preguntá en la tuya cómo se calcula el monto para la moto que querés.',
                '**Seguro:** pedí cotización en al menos dos aseguradoras con la marca, el modelo y el año exactos, y preguntá qué datos de la moto cambian el precio. Antes, leé [qué cubre un seguro contra terceros](/guias/seguro-contra-terceros-para-motos).',
                '**Mantenimiento:** cubiertas, cadena y repuestos suelen ser más caros en motos más grandes. Tenés más detalle en [cuánto cuesta mantener una moto](/guias/cuanto-cuesta-mantener-una-moto).',
            ]],
            'Si la vas a sacar en cuotas, calculá la cuota junto con estos gastos fijos, no sola. Leé [cómo funciona comprar una moto en cuotas](/guias/comprar-moto-en-cuotas-en-paraguay). moto.com.py no otorga créditos ni garantiza aprobación: la condición la define el comercio o la financiera.',
            ]],
            ['h2' => 'El registro que necesitás', 'id' => 'el-registro-que-necesitas', 'body' => [
            'Antes de elegir, confirmá que tu registro te habilita para la moto que querés. Preguntalo en la oficina de registros de tu municipalidad, con la cilindrada de la moto anotada. Si todavía no tenés registro, preguntá ahí mismo qué necesitás para sacarlo. Si recién empezás a manejar, esto puede decidir la compra por vos.',
            ]],
            ['h2' => 'Qué cilindrada de moto elegir: una forma simple de decidir', 'id' => 'que-cilindrada-de-moto-elegir-una-forma-simple-de-decidir', 'body' => [
            ['ol' => [
                'Anotá para qué la vas a usar la mayor parte del tiempo, no el viaje que hacés una vez al año.',
                'Anotá si vas a llevar acompañante o carga seguido.',
                'Confirmá en la municipalidad que tu registro te habilita para esa moto.',
                'Sumá precio, habilitación, seguro y mantenimiento.',
                'Probá al menos dos motos de cilindradas distintas antes de decidir.',
            ]],
            'Si después de estos pasos seguís entre dos opciones, quedate con la que te resulte más cómoda de manejar en tu recorrido de todos los días. Es la que más vas a usar.',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['que-revisar-antes-de-comprar-una-moto-usada', 'moto-0-km-o-usada', 'que-moto-conviene-para-trabajar', 'seguro-contra-terceros-para-motos'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'como-comprar-una-moto-usada-sin-que-te-estafen' => [
        'group'           => 'compra',
        'title'           => 'Cómo comprar una moto usada sin que te estafen',
        'navLabel'        => 'Cómo comprar una moto usada sin que te estafen',
        'seoTitle'        => 'Cómo comprar una moto usada sin que te estafen',
        'metaDescription' => 'Cómo comprar una moto usada en Paraguay sin que te estafen: señales de fraude, cómo encontrarte con el vendedor y cómo pagar sin riesgo.',
        'query'           => 'comprar moto usada paraguay',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Cómo comprar una moto usada sin que te estafen', 'lead' => 'Las trampas más comunes al comprar una moto usada, cómo encontrarte con el vendedor sin riesgo y cómo pagar para no perder la plata.'],
        'intro'           => [
            'Una moto usada puede ser una buena compra, pero los clasificados de motos también atraen estafadores, y casi todas las estafas se repiten con el mismo libreto. Si lo conocés, lo ves venir.',
            'Una aclaración antes de empezar: en moto.com.py no tenemos las motos, no verificamos su estado mecánico ni a nombre de quién están, y no intermediamos pagos.',
        ],
        'sections'        => [
            ['h2' => 'La regla corta', 'id' => 'la-regla-corta', 'body' => [
            'Antes de pagar: andá a ver la moto en persona, revisá que los papeles coincidan con el vendedor, no transfieras plata por adelantado y desconfiá de los precios muy por debajo de lo normal.',
            ]],
            ['h2' => 'Las trampas más comunes', 'id' => 'las-trampas-mas-comunes', 'body' => [
            '**El vendedor que "está en el exterior"**',
            'Te dice que está en Brasil o en Argentina, que te manda la moto y que sólo tenés que señar primero. El precio suele ser bajísimo. No hay moto: hay alguien esperando tu transferencia. Si no podés ver la moto, no hay compra.',
            '**La seña antes de ver la moto**',
            '"Reservala con una transferencia, que hay otros interesados." El apuro es parte del truco. No mandes plata por una moto que no viste, aunque sea un monto chico.',
            '**El precio anzuelo**',
            'La publicación tiene un precio que llama la atención y, cuando escribís, aparece otro, o "esa ya se vendió pero tengo otra". Compará con otras motos usadas del mismo modelo y año: si una está muy por debajo del resto, preguntate por qué.',
            '**La moto robada**',
            'Suele venir sin papeles, con precio bajo, apuro por cerrar y fotos malas. Fijate que los números de chasis y de motor grabados en la moto sean iguales a los de los papeles; si están limados, repintados o no coinciden, no sigas. Antes de firmar, pedí el informe del Registro sobre la moto. Si tenés dudas sobre el origen de la moto, preguntá en la comisaría de tu zona cómo verificar si tiene denuncia de robo antes de pagar.',
            '**Los papeles "en trámite"**',
            'Transferencia pendiente, deuda de habilitación municipal o multas, y la promesa de que "eso se arregla después". Pedí ver los comprobantes; si no hay ninguno, puede que la moto no se pueda transferir limpia. Te lo explicamos en [qué papeles tiene que tener una moto al día](/guias/papeles-de-una-moto-al-dia).',
            '**El que se hace pasar por comercio**',
            'Alguien usa el nombre de un comercio conocido para darte confianza. Si alguien te dice que es de un comercio, buscá por tu cuenta el teléfono o la dirección de ese comercio y confirmá ahí antes de pagar.',
            '**El falso crédito**',
            'Te ofrecen financiación y te piden foto de tu cédula, datos bancarios o un pago por "gastos administrativos" antes de ver ningún contrato. Nuestro formulario de consulta no te pide cédula, número de cuenta ni ningún pago. Si alguien te pide eso en nombre de moto.com.py, no somos nosotros.',
            ]],
            ['h2' => 'Cómo encontrarte con el vendedor', 'id' => 'como-encontrarte-con-el-vendedor', 'body' => [
            ['list' => [
                '**De día y en un lugar con gente.** Nada de encuentros en lugares aislados o de noche.',
                '**Acompañado,** y avisale a alguien a dónde vas.',
                '**Con el dueño.** El que te muestra la moto tiene que ser el que figura en los papeles. Si "después te firma el dueño", desconfiá.',
                '**Con alguien que sepa.** Si no entendés de mecánica, llevá a alguien que sí o pedí revisarla en un taller de tu confianza. Te sirve [qué revisar antes de comprar una moto usada](/guias/que-revisar-antes-de-comprar-una-moto-usada).',
                '**Para probarla,** llevá tu casco y tu licencia, y manejala vos.',
            ]],
            ]],
            ['h2' => 'Cómo pagar', 'id' => 'como-pagar', 'body' => [
            ['ol' => [
                '**Nunca antes de ver la moto y los papeles.** Ni seña, ni reserva, ni "para el flete".',
                '**Pagá cuando se firma la compraventa,** no antes. El orden del trámite está en [cómo transferir una moto en Paraguay](/guias/como-transferir-una-moto-en-paraguay). Antes de ir, preguntale al escribano o al Registro qué documento hace falta para tu caso.',
                '**Que el pago quede registrado.** Si pagás por transferencia, que la cuenta esté a nombre del dueño que figura en los papeles; si es otro nombre, pará. En efectivo, nunca en la calle.',
                '**Pedí un recibo firmado** con los datos de la moto (chasis, motor y chapa) y guardá copia de todo.',
            ]],
            ]],
            ['h2' => 'Si algo no te cierra', 'id' => 'si-algo-no-te-cierra', 'body' => [
            ['list' => [
                'Si todavía no pagaste, no sigas. Denunciá el aviso en el sitio o la red donde lo viste.',
                'Si ya perdiste plata, hacé la denuncia cuanto antes y llevá las capturas de los mensajes y los comprobantes de pago. Podés empezar por la comisaría más cercana: ahí te dicen cómo sigue la denuncia.',
            ]],
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['papeles-de-una-moto-al-dia', 'que-revisar-antes-de-comprar-una-moto-usada', 'como-transferir-una-moto-en-paraguay'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'como-transferir-una-moto-en-paraguay' => [
        'group'           => 'tramites',
        'title'           => 'Cómo transferir una moto en Paraguay: pasos y papeles',
        'navLabel'        => 'Cómo transferir una moto en Paraguay: pasos y papeles',
        'seoTitle'        => 'Cómo transferir una moto en Paraguay: pasos y papeles',
        'metaDescription' => 'Cómo transferir una moto en Paraguay: qué papeles pedir al vendedor, dónde se hace el trámite y qué revisar antes de pagar. Guía paso a paso.',
        'query'           => 'transferencia de chapa moto paraguay',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Cómo transferir una moto en Paraguay: pasos y papeles', 'lead' => 'Qué papeles pedir, en qué orden hacer el trámite y qué revisar antes de pagar, para que la moto quede a tu nombre sin sorpresas.'],
        'intro'           => [
            'Comprar una moto usada no termina cuando pagás: termina cuando la moto está a tu nombre. Mientras la transferencia no esté hecha, para los papeles la moto sigue siendo del vendedor, y eso te puede complicar si hay una multa, un accidente o si querés venderla más adelante.',
            'Esta guía te cuenta el orden del trámite y qué revisar en cada paso. Los montos, los plazos y los requisitos cambian: confirmalos en el Registro de Automotores y en tu municipalidad antes de ir.',
        ],
        'sections'        => [
            ['h2' => 'Antes de pagar: lo que tenés que ver', 'id' => 'antes-de-pagar-lo-que-tenes-que-ver', 'body' => [
            'Pedile al vendedor los papeles de la moto y fijate que coincidan con la moto y con la persona:',
            ['list' => [
                '**El título o la cédula de la moto** a nombre de quien te la vende.',
                '**La cédula de identidad del vendedor**, y que el nombre sea el mismo que figura en los papeles de la moto.',
                '**Los números de chasis y de motor** grabados en la moto, iguales a los de los papeles. Si están limados, repintados o no coinciden, no sigas.',
                '**La habilitación municipal al día** (lo que se paga cada año en la municipalidad). Si hay deuda, preguntá en la municipalidad si hay que saldarla para transferir.',
            ]],
            'Si la moto tiene una prenda (porque todavía se está pagando en cuotas a una financiera), no se puede transferir libre hasta que se levante. Preguntá en el Registro cómo se consulta y cuánto cuesta el informe.',
            ]],
            ['h2' => 'Paso 1: el informe de la moto', 'id' => 'paso-1-el-informe-de-la-moto', 'body' => [
            'Antes de firmar nada, pedí un informe del Registro sobre la moto: te dice a nombre de quién está y si tiene prendas, embargos o inhibiciones. Preguntá en el Registro cómo se pide y cuánto cuesta hoy.',
            'Si el informe no coincide con lo que te dijo el vendedor, no pagues.',
            ]],
            ['h2' => 'Paso 2: la compraventa', 'id' => 'paso-2-la-compraventa', 'body' => [
            'La transferencia se formaliza con un documento de compraventa firmado por las dos partes. Preguntá en el Registro o a un escribano qué documento exigen para tu caso y si las firmas tienen que ir certificadas.',
            'Llevá a la firma:',
            ['list' => [
                'Tu cédula y la del vendedor.',
                'Los papeles originales de la moto.',
                'El comprobante de la habilitación municipal.',
            ]],
            ]],
            ['h2' => 'Paso 3: la inscripción a tu nombre', 'id' => 'paso-3-la-inscripcion-a-tu-nombre', 'body' => [
            'Con la compraventa firmada, la transferencia se inscribe en el Registro para que la moto quede a tu nombre. Preguntá qué plazo tenés, cuánto cuesta y en qué oficinas se hace.',
            'Hasta que tengas el papel nuevo a tu nombre, guardá la copia de la compraventa y el comprobante del trámite.',
            ]],
            ['h2' => 'Paso 4: la municipalidad', 'id' => 'paso-4-la-municipalidad', 'body' => [
            'Después de la inscripción, preguntá en la municipalidad de tu ciudad qué tenés que hacer para que el pago anual de la habilitación quede a tu nombre.',
            ]],
            ['h2' => 'Cuánto cuesta', 'id' => 'cuanto-cuesta', 'body' => [
            'No te podemos dar un número confiable: depende de los aranceles del Registro, de si interviene un escribano y de la municipalidad. Preguntá los costos antes de empezar y acordá con el vendedor quién paga qué.',
            ]],
            ['h2' => 'Señales para no seguir', 'id' => 'senales-para-no-seguir', 'body' => [
            ['list' => [
                'El vendedor no es el que figura en los papeles y "después te firma el dueño".',
                'Te pide una seña por transferencia antes de que veas la moto.',
                '"Los papeles están en trámite" y no te muestra ningún comprobante.',
                'El precio está muy por debajo de lo que piden por motos parecidas.',
            ]],
            'Si te pasa algo de esto, no pagues. Más señales en [cómo comprar una moto usada sin que te estafen](/guias/como-comprar-una-moto-usada-sin-que-te-estafen).',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['que-revisar-antes-de-comprar-una-moto-usada', 'como-comprar-una-moto-usada-sin-que-te-estafen'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'papeles-de-una-moto-al-dia' => [
        'group'           => 'tramites',
        'title'           => 'Qué papeles tiene que tener una moto al día',
        'navLabel'        => 'Qué papeles tiene que tener una moto al día',
        'seoTitle'        => 'Qué papeles tiene que tener una moto al día',
        'metaDescription' => 'Qué papeles tiene que tener una moto usada al día en Paraguay, qué es la transferencia pendiente y qué riesgo corrés si comprás así.',
        'query'           => 'papeles moto paraguay',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Qué papeles tiene que tener una moto al día', 'lead' => 'Los documentos que tiene que tener una moto usada para comprarla tranquilo, qué significa "transferencia pendiente" y qué riesgo corrés si la aceptás así.'],
        'intro'           => [
            'Una moto con los papeles al día se transfiere, se asegura y se vuelve a vender sin problemas. Una con papeles pendientes te puede dejar con una moto que no podés poner a tu nombre. Antes de pagar, pedí ver cada documento.',
            'Los nombres de los documentos y los requisitos cambian: confirmalos en el Registro de Automotores y en tu municipalidad antes de ir.',
        ],
        'sections'        => [
            ['h2' => 'Los papeles que tenés que ver', 'id' => 'los-papeles-que-tenes-que-ver', 'body' => [
            '**El título de la moto**',
            'Es el documento que dice quién es el dueño. Tiene que estar a nombre de quien te la vende, y el nombre tiene que ser el mismo que el de su cédula de identidad.',
            '**La cédula de la moto**',
            'Es el documento que identifica a la moto. Fijate que los números de chasis y de motor que figuran ahí sean iguales a los grabados en la moto.',
            '**La chapa**',
            'Tiene que estar puesta, legible y coincidir con los papeles. Si falta, pedí el comprobante de la reposición y preguntá en el Registro cómo se tramita.',
            '**La habilitación municipal**',
            'Es el pago anual que se hace en la municipalidad. Pedí el comprobante del último año y preguntá en la municipalidad si queda alguna deuda.',
            '**Las multas**',
            'Preguntá si la moto tiene multas pendientes y pedí que te muestre dónde lo consultó.',
            '**El seguro**',
            'Si la moto tiene seguro, pedí la póliza vigente. Te lo explicamos en [seguro contra terceros para motos](/guias/seguro-contra-terceros-para-motos).',
            '**El informe del Registro**',
            'No lo trae el vendedor: lo pedís vos. Te dice a nombre de quién está la moto y si tiene prendas, embargos o inhibiciones. Si la moto todavía se está pagando en cuotas, puede tener una prenda y no se transfiere libre hasta que se levante.',
            ]],
            ['h2' => 'Qué significa "transferencia pendiente"', 'id' => 'que-significa-transferencia-pendiente', 'body' => [
            'Es cuando la moto cambió de manos pero nunca se inscribió a nombre del nuevo dueño: los papeles dicen una persona y la moto la tiene otra. A veces se vendió dos o tres veces y sigue a nombre del primero.',
            'Lo vas a escuchar como "la moto está a nombre de mi cuñado", "los papeles están en trámite" o "después te firma el dueño". Para transferirla a tu nombre vas a necesitar la firma de la persona que figura en los papeles, no la de quien te la vende.',
            ]],
            ['h2' => 'Qué riesgo corrés', 'id' => 'que-riesgo-corres', 'body' => [
            ['list' => [
                '**Que no la puedas poner a tu nombre.** Si el titular no aparece, no quiere firmar o falleció, el trámite se complica o se traba.',
                '**Encontrarte con deudas.** Habilitación atrasada, multas o una prenda que no conocías. Preguntá en la municipalidad y en el Registro cuáles siguen a la moto.',
                '**Que sea robada.** Las motos robadas suelen venir así: "en trámite" y con precio bajo. Más señales en [cómo comprar una moto usada sin que te estafen](/guias/como-comprar-una-moto-usada-sin-que-te-estafen).',
                '**Problemas para asegurarla o venderla después.** Preguntale a la aseguradora si exige que la moto esté a tu nombre.',
            ]],
            'Si igual te interesa la moto, lo más seguro es que la compraventa la firme el titular que figura en los papeles y que pagues recién ahí. El paso a paso está en [cómo transferir una moto en Paraguay](/guias/como-transferir-una-moto-en-paraguay).',
            ]],
            ['h2' => 'Checklist rápido', 'id' => 'checklist-rapido', 'body' => [
            ['ol' => [
                'El título está a nombre de quien te vende y coincide con su cédula.',
                'Los números de chasis y de motor de la moto son iguales a los de los papeles.',
                'La chapa está puesta y coincide con los papeles.',
                'La habilitación municipal está al día, con comprobante.',
                'Pediste el informe del Registro y no tiene prendas ni embargos.',
            ]],
            'Lo que dice un aviso es lo que declara el vendedor. Si lo que te muestran no coincide con lo publicado, no sigas hasta aclararlo.',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['que-revisar-antes-de-comprar-una-moto-usada', 'seguro-contra-terceros-para-motos', 'como-comprar-una-moto-usada-sin-que-te-estafen', 'como-transferir-una-moto-en-paraguay'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'comprar-moto-en-cuotas-en-paraguay' => [
        'group'           => 'precios',
        'title'           => 'Comprar una moto en cuotas en Paraguay: cómo funciona',
        'navLabel'        => 'Comprar una moto en cuotas en Paraguay: cómo funciona',
        'seoTitle'        => 'Comprar una moto en cuotas en Paraguay: cómo funciona',
        'metaDescription' => 'Cómo funciona comprar una moto en cuotas en Paraguay: entrega, cuotas, qué preguntar al comercio y cómo comparar el costo total con el contado.',
        'query'           => 'motos en cuotas paraguay',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Comprar una moto en cuotas en Paraguay: cómo funciona', 'lead' => 'Qué es la entrega, qué preguntar antes de ir al comercio, cómo calcular cuánto terminás pagando en total y qué mirar antes de firmar un plan en cuotas.'],
        'intro'           => [
            'Si no tenés el total para pagar una moto al contado, las motos en cuotas en Paraguay te permiten pagar una parte al principio y el resto de a poco. Acá te explicamos cómo funciona y cómo saber cuánto terminás pagando.',
            'Antes de seguir: moto.com.py no otorga créditos ni garantiza aprobación. Quien decide es el comercio o la financiera.',
        ],
        'sections'        => [
            ['h2' => 'Motos en cuotas: cómo funcionan la entrega y las cuotas', 'id' => 'motos-en-cuotas-como-funcionan-la-entrega-y-las-cuotas', 'body' => [
            'Los comercios suelen pedir una entrega y financiar el resto en cuotas. La entrega se paga al principio; las cuotas, cada mes durante el plazo acordado. En los avisos lo vas a ver escrito así: "Entrega de X + N cuotas de Y".',
            'Preguntá quién te financia: si el crédito lo da el mismo comercio o una financiera o un banco con el que trabaja. Es importante porque con esa empresa vas a firmar el contrato y a ella le vas a pagar las cuotas.',
            'Preguntá también si la moto va a quedar con alguna garantía a favor de quien te financia mientras pagás (por ejemplo, una prenda), qué significa eso si querés venderla o transferirla antes de terminar, y quién paga ese trámite.',
            ]],
            ['h2' => 'Qué preguntar antes de ir', 'id' => 'que-preguntar-antes-de-ir', 'body' => [
            'Cada comercio y cada financiera pone sus propios requisitos. Llamá o escribí antes de ir y preguntá qué te van a pedir. Estas son las preguntas que conviene hacer:',
            ['list' => [
                '**Documento de identidad:** qué documento piden y si tiene que estar vigente.',
                '**Comprobante de ingresos:** qué aceptan si sos empleado y qué aceptan si sos independiente.',
                '**Comprobante de domicilio:** si lo piden y qué documento sirve.',
                '**Garante o codeudor:** si te van a pedir uno y en qué casos.',
                '**Historial de crédito:** si lo consultan y cómo lo tienen en cuenta.',
                '**Edad y antigüedad laboral:** si piden una edad mínima o una antigüedad mínima en el trabajo.',
            ]],
            'Anotá las respuestas. Así llevás todo la primera vez y podés comparar lo que te pide cada lugar.',
            ]],
            ['h2' => 'Cuánto pagás en total', 'id' => 'cuanto-pagas-en-total', 'body' => [
            'La cuota sola no te dice cuánto cuesta la moto. Para saberlo, hacé esta cuenta con los números que te dé el comercio:',
            '**Total en cuotas = entrega + (valor de la cuota × cantidad de cuotas)**',
            'Después comparalo con el precio al contado de la misma moto:',
            '**Costo de financiarla = total en cuotas − precio al contado**',
            'Por ejemplo, si una moto cuesta P al contado y te ofrecen una entrega E más N cuotas de C, pagás en total E + C × N. Si eso es mayor que P, la diferencia es lo que te cuesta financiarla.',
            'Tené en cuenta:',
            ['list' => [
                '**Una cuota más baja no siempre es más barata.** Si son más cuotas, el total puede ser mayor. Compará siempre el total, no sólo la cuota.',
                '**Preguntá qué incluye la cuota y qué se cobra aparte:** seguro, gastos de otorgamiento, trámites u otros cargos. Todo lo que se paga aparte sumalo al total antes de comparar.',
                '**Pedí por escrito la tasa de interés y el costo total del crédito,** antes de firmar. Si comparás dos planes, compará los dos con los mismos datos.',
                '**Preguntá si la cuota es fija** o si puede cambiar durante el plazo.',
            ]],
            ]],
            ['h2' => 'Antes de firmar', 'id' => 'antes-de-firmar', 'body' => [
            ['ol' => [
                'Pedí el plan completo por escrito: entrega, cantidad de cuotas, valor de cada una y total.',
                'Leé el contrato entero y preguntá qué pasa si te atrasás con una cuota: cuánto es el recargo y qué puede pasar con la moto.',
                'Preguntá si podés adelantar cuotas o cancelar todo antes y si eso tiene algún costo.',
                'Sumá a la cuota lo que cuesta tener la moto: combustible, seguro y mantenimiento. Te sirve [cuánto cuesta mantener una moto](/guias/cuanto-cuesta-mantener-una-moto).',
                'Si la moto es usada, revisá los papeles igual que si la pagaras al contado: [qué papeles tiene que tener una moto al día](/guias/papeles-de-una-moto-al-dia).',
            ]],
            'Si algo del contrato no lo entendés, no firmes en el momento: llevátelo, leelo con calma y volvé con tus preguntas.',
            ]],
            ['h2' => 'Cuidado con los falsos créditos', 'id' => 'cuidado-con-los-falsos-creditos', 'body' => [
            'Desconfiá de quien te pide plata por adelantado para "aprobar" el crédito o tus datos bancarios antes de mostrarte un contrato. Nuestro formulario de consulta no te pide cédula, número de cuenta ni ningún pago; si alguien te pide eso en nombre de moto.com.py, no somos nosotros. Más señales en [cómo comprar una moto usada sin que te estafen](/guias/como-comprar-una-moto-usada-sin-que-te-estafen).',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['cuanto-cuesta-mantener-una-moto', 'papeles-de-una-moto-al-dia', 'como-comprar-una-moto-usada-sin-que-te-estafen'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'cuanto-cuesta-mantener-una-moto' => [
        'group'           => 'precios',
        'title'           => 'Cuánto cuesta mantener una moto por mes',
        'navLabel'        => 'Cuánto cuesta mantener una moto por mes',
        'seoTitle'        => 'Cuánto cuesta mantener una moto por mes',
        'metaDescription' => 'Cuánto cuesta mantener una moto por mes en Paraguay: combustible, service, aceite, cubiertas, cadena, habilitación y seguro. Calculá tu propio costo.',
        'query'           => 'mantenimiento moto costo',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Cuánto cuesta mantener una moto por mes', 'lead' => 'Los gastos de tener una moto, uno por uno, y una forma simple de calcular tu costo mensual con tus propios números antes de comprar.'],
        'intro'           => [
            'El precio de la moto es lo que pagás una vez. El costo de mantenimiento de la moto es lo que pagás todos los meses, y conviene calcularlo antes de comprar, sobre todo si la vas a pagar en cuotas o la usás para trabajar.',
            'No te vamos a dar precios: cambian seguido y dependen de tu ciudad, del modelo y del lugar donde compres. Te damos la lista de gastos, dónde conseguir cada dato y una forma de hacer tu propia cuenta. Los precios del momento pedíselos a un taller, a una casa de repuestos o al comercio donde comprás la moto.',
        ],
        'sections'        => [
            ['h2' => 'Los gastos, uno por uno', 'id' => 'los-gastos-uno-por-uno', 'body' => [
            '**Combustible**',
            'Es el gasto que más depende de vos. Para calcularlo necesitás tres datos:',
            ['list' => [
                '**Cuántos kilómetros hacés por mes.** Si no lo sabés, anotá el kilometraje del tablero hoy y otra vez dentro de una semana, y multiplicá la diferencia por cuatro.',
                '**Cuántos kilómetros hace tu moto por litro.** Mirá la ficha técnica del fabricante, pero confirmalo con tu uso: llená el tanque, anotá el kilometraje, andá normalmente y la próxima vez que cargues dividí los kilómetros recorridos por los litros que cargaste.',
                '**El precio del litro de nafta que usás.** Tomalo del surtidor de la estación donde cargás.',
            ]],
            '**Service**',
            'El service periódico (revisión general, ajustes, limpieza) se hace cada tantos kilómetros o cada tantos meses, lo que pase primero. El intervalo está en el manual del propietario de tu modelo; si no lo tenés, pedíselo al comercio o a un taller que trabaje con esa marca. El precio del service preguntalo en el taller antes de dejar la moto.',
            'Si la moto es 0 km, preguntá en el comercio qué services pide la garantía, cada cuánto hay que hacerlos y si tienen costo.',
            '**Aceite**',
            'El cambio de aceite es el gasto de mantenimiento más frecuente. Cada cuántos kilómetros se cambia y cuántos litros lleva lo dice el manual del propietario. Con ese dato, pedí en la casa de repuestos el precio del aceite que corresponde y en el taller el de la mano de obra.',
            '**Cubiertas**',
            'Las cubiertas se gastan según los kilómetros, el peso que llevás y el estado de las calles. Para saber cuánto te duran, anotá el kilometraje cuando ponés una cubierta nueva y otra vez cuando la cambiás. La medida está grabada en el costado de la cubierta: con ese dato pedí precio en la gomería o en la casa de repuestos.',
            '**Cadena, piñón y corona**',
            'Si tu moto es a cadena, el kit de transmisión se cambia completo cuando se gasta. Lubricar y tensar la cadena seguido lo hace durar más. Preguntá en el taller cuánto cuesta el kit con la colocación y anotá el kilometraje cuando lo cambiás, así sabés cuánto te dura a vos.',
            '**Frenos y otros repuestos**',
            'Pastillas o zapatas de freno, filtro de aire, bujía, lámparas. De a uno no parecen mucho, pero suman. Pedí en el taller que te digan cada cuánto conviene revisarlos en tu modelo y cuánto cuesta cada uno.',
            'Guardá un poco cada mes para un imprevisto: una caída o una pieza que se rompe sin aviso.',
            '**Habilitación municipal**',
            'Es el pago anual a la municipalidad por la moto y la chapa. Preguntá en la municipalidad de tu ciudad cuánto te corresponde pagar y cuándo vence. Para el cálculo mensual, dividí el monto anual por 12.',
            '**Seguro**',
            'Si tenés o pensás contratar un seguro, sumá lo que pagás por él. Pedí una cotización a la aseguradora con la cobertura que te interesa. Si no sabés qué cubre cada tipo, leé [qué cubre un seguro contra terceros para motos](/guias/seguro-contra-terceros-para-motos).',
            '**La cuota, si la estás pagando**',
            'No es mantenimiento, pero sale del mismo bolsillo. Si compraste en cuotas, sumala para ver cuánto te cuesta la moto de verdad por mes.',
            ]],
            ['h2' => 'Cómo calcular el costo de mantenimiento de tu moto por mes', 'id' => 'como-calcular-el-costo-de-mantenimiento-de-tu-moto-por-mes', 'body' => [
            'Agarrá papel o la calculadora del celular y seguí estos pasos:',
            ['ol' => [
                '**Combustible por mes:** kilómetros por mes ÷ kilómetros por litro × precio del litro.',
                '**Gastos por kilómetro:** para cada gasto que depende de lo que andás (aceite, cubiertas, kit de transmisión, frenos), dividí el precio por los kilómetros que dura. Sumá todo y multiplicalo por tus kilómetros del mes.',
                '**Gastos por tiempo:** el service (si se hace por meses), la habilitación y el seguro. Pasá cada uno a monto mensual: si es anual, dividilo por 12.',
                '**Reserva para imprevistos:** un monto fijo que decidás vos.',
                '**Sumá los cuatro.** Ese es tu costo mensual sin la cuota. Si estás pagando la moto, sumala aparte.',
            ]],
            'Un ejemplo de cómo se arma, sin números: si hacés el doble de kilómetros que otra persona con la misma moto, tu gasto en combustible, aceite y cubiertas es más o menos el doble, pero la habilitación te cuesta lo mismo. Por eso quien trabaja con la moto tiene que mirar sobre todo los gastos por kilómetro.',
            '**Dónde conseguir cada dato**',
            ['list' => [
                '**Manual del propietario:** intervalos de service y de cambio de aceite, cantidad de aceite y medida de las cubiertas.',
                '**Taller:** precio del service, de la mano de obra y de los repuestos que se cambian con más frecuencia.',
                '**Casa de repuestos o gomería:** precio del aceite, de las cubiertas y del kit de transmisión.',
                '**Estación de servicio:** precio del litro de nafta.',
                '**Municipalidad:** monto y vencimiento de la habilitación.',
                '**Aseguradora:** cotización del seguro.',
            ]],
            'Los precios cambian: repetí la cuenta cada tanto con los precios nuevos.',
            ]],
            ['h2' => 'Qué hace que cueste más o menos', 'id' => 'que-hace-que-cueste-mas-o-menos', 'body' => [
            ['list' => [
                '**La cilindrada y el modelo:** el consumo y el precio de los repuestos cambian de una moto a otra. Compará las fichas técnicas y pedí precio de los repuestos de los modelos que estás mirando. Si todavía no elegiste, te sirve [125, 150 o 200 cc: cuál elegir](/guias/125-150-o-200-cc-cual-elegir).',
                '**Que haya repuestos en tu ciudad:** si hay que traerlos de lejos, pagás más y esperás más. Preguntá en el taller de tu zona si consigue repuestos para esa marca.',
                '**Cómo la cuidás:** revisar la presión de las cubiertas, lubricar la cadena y no saltearte los cambios de aceite evita gastos grandes después.',
                '**0 km o usada:** una usada puede venir con cosas para cambiar pronto. Preguntá qué se le hizo y cuándo.',
            ]],
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['que-moto-conviene-para-trabajar', 'seguro-contra-terceros-para-motos', '125-150-o-200-cc-cual-elegir'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'cuanto-vale-mi-moto-usada' => [
        'group'           => 'precios',
        'title'           => 'Cuánto vale mi moto usada: cómo ponerle un precio justo',
        'navLabel'        => 'Cuánto vale mi moto usada: cómo ponerle un precio justo',
        'seoTitle'        => 'Cuánto vale mi moto usada: cómo ponerle un precio justo',
        'metaDescription' => 'Cuánto vale mi moto usada: cómo calcular un precio justo comparando motos parecidas por marca, modelo, año y km, estado y papeles.',
        'query'           => 'cuanto vale mi moto usada',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Cuánto vale mi moto usada: cómo ponerle un precio justo', 'lead' => 'Un método simple para ponerle precio a tu moto usada comparando con motos parecidas publicadas, según estado, papeles y margen para negociar.'],
        'intro'           => [
            '"¿Cuánto vale mi moto usada?" es lo primero que te preguntás cuando decidís venderla. No hay un número único que sirva para todas: en la práctica, el precio lo define lo que los compradores están dispuestos a pagar por una moto como la tuya, hoy y en tu zona. Lo que sí podés hacer es llegar a un precio justo con un método ordenado.',
            'En esta guía no te damos precios de mercado ni porcentajes de cuánto pierde una moto por año, porque cambian según el modelo y el momento. Te damos los pasos para que lo calcules vos con datos reales.',
        ],
        'sections'        => [
            ['h2' => 'Paso 1: juntá los datos de tu moto', 'id' => 'paso-1-junta-los-datos-de-tu-moto', 'body' => [
            'Antes de comparar, tené a mano lo que el comprador te va a preguntar:',
            ['list' => [
                '**Marca y modelo exactos**, como figuran en los papeles, no el nombre que le dicen en la calle.',
                '**Año** del modelo.',
                '**Kilometraje** que marca el tablero.',
                '**Cilindrada.**',
                '**Estado de los papeles:** si están a tu nombre, si la habilitación municipal está al día y si la moto tiene prenda. Si no sabés qué revisar, leé [qué papeles tiene que tener una moto al día](/guias/papeles-de-una-moto-al-dia).',
            ]],
            ]],
            ['h2' => 'Paso 2: buscá motos parecidas publicadas', 'id' => 'paso-2-busca-motos-parecidas-publicadas', 'body' => [
            'La mejor referencia es lo que piden hoy por motos como la tuya. Buscá avisos de motos usadas y elegí los que coincidan en estos tres datos:',
            ['ol' => [
                '**Misma marca y modelo.** Una moto de otra marca con la misma cilindrada no te sirve como referencia directa.',
                '**Año cercano.** Si no hay del mismo año, mirá uno o dos años para cada lado y tenelo en cuenta.',
                '**Kilometraje parecido.** Dos motos del mismo año pueden valer distinto si una tiene mucho más uso.',
            ]],
            'Anotá los precios de todas las que encuentres, no sólo de una. Una sola publicación puede estar muy alta o muy baja por razones que no conocés. Si encontrás pocas, ampliá la búsqueda a todo el país o mirá también modelos muy parecidos de la misma marca, con cuidado.',
            'Tené en cuenta que el precio publicado es lo que pide el vendedor, no lo que finalmente cobró. Es un punto de partida, no el valor final.',
            ]],
            ['h2' => 'Paso 3: mirá el precio de la 0 km', 'id' => 'paso-3-mira-el-precio-de-la-0-km', 'body' => [
            'Si el modelo todavía se vende nuevo, fijate cuánto piden los comercios por la 0 km. Te sirve como techo: si tu precio queda muy cerca del de la misma moto 0 km, con garantía y sin uso, es muy probable que el comprador prefiera la nueva.',
            ]],
            ['h2' => 'Paso 4: ajustá por el estado de tu moto', 'id' => 'paso-4-ajusta-por-el-estado-de-tu-moto', 'body' => [
            'Con los precios anotados, ubicá tu moto dentro de ese grupo. Pensá con honestidad en qué está mejor y en qué está peor que las otras:',
            ['list' => [
                '**Motor y mantenimiento:** si arranca bien, no hace ruidos raros y tenés comprobantes de los services en un taller, suma.',
                '**Cubiertas, cadena y frenos:** si hay que cambiarlos pronto, el comprador lo va a descontar.',
                '**Estética:** raspones, plásticos rotos o el asiento gastado bajan el precio aunque la moto ande bien.',
                '**Modificaciones:** un escape cambiado o piezas que no son originales no siempre suman; a muchos compradores les preocupan.',
                '**Accesorios útiles** que incluís, como baúl, casco o alarma: pueden ayudarte a cerrar la venta, pero no esperes que el comprador los pague por su valor completo.',
            ]],
            'Si algo hay que arreglar, tenés dos caminos: arreglarlo antes de publicar, o bajar el precio y decirlo en la descripción. Lo que no conviene es esconderlo.',
            ]],
            ['h2' => 'Paso 5: los papeles también tienen precio', 'id' => 'paso-5-los-papeles-tambien-tienen-precio', 'body' => [
            'Una moto con los papeles al día y a nombre del vendedor se vende más fácil. Si la moto no está a tu nombre, tiene deudas en la municipalidad o tiene una prenda sin levantar, el comprador va a tener que hacer trámites y gastar plata, y lo va a tener en cuenta al ofrecer. Si tu moto tiene prenda, averiguá con quien te financió cómo levantarla antes de publicar.',
            'Lo más simple es resolver los papeles antes y publicar con todo en regla. Así podés pedir un precio más cercano al de las motos parecidas que están en orden.',
            ]],
            ['h2' => 'Paso 6: dejá un margen para negociar', 'id' => 'paso-6-deja-un-margen-para-negociar', 'body' => [
            'Muchos compradores van a pedir un descuento. Decidí antes de publicar:',
            ['list' => [
                '**El precio que publicás.**',
                '**El mínimo que aceptás.** Anotalo y no lo cambies en medio de una charla por WhatsApp.',
            ]],
            'La diferencia entre los dos es tu margen. Si el precio publicado queda muy por encima de las motos parecidas, nadie te escribe; si queda muy por debajo, el comprador desconfía y piensa que algo anda mal con la moto o con los papeles.',
            'Si aceptás otra moto como parte de pago o si el precio es negociable, decilo en el aviso: te ahorra mensajes.',
            ]],
            ['h2' => 'Cómo saber si el precio de tu moto usada está bien', 'id' => 'como-saber-si-el-precio-de-tu-moto-usada-esta-bien', 'body' => [
            'Después de publicar, las consultas te dan una pista:',
            ['list' => [
                'Si pasan los días y nadie te escribe, revisá el precio y las fotos comparando otra vez con las publicaciones parecidas.',
                'Si te escriben muchos pero todos piden un descuento grande, puede que el precio esté alto para el estado de la moto.',
                'Si te escriben muchísimos apenas publicás, puede que lo hayas puesto bajo.',
            ]],
            'Nadie te puede asegurar en cuánto tiempo se vende una moto. Lo que sí ayuda es un precio que se pueda explicar comparando con motos parecidas.',
            ]],
            ['h2' => 'Antes de publicar', 'id' => 'antes-de-publicar', 'body' => [
            'Con el precio definido, sacale buenas fotos: leé [cómo sacar buenas fotos para vender tu moto](/guias/como-sacar-buenas-fotos-para-vender-tu-moto). Cuando la vendas, hacé la transferencia como corresponde con [cómo transferir una moto en Paraguay](/guias/como-transferir-una-moto-en-paraguay).',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['papeles-de-una-moto-al-dia', 'como-sacar-buenas-fotos-para-vender-tu-moto', 'como-transferir-una-moto-en-paraguay'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'moto-0-km-o-usada' => [
        'group'           => 'compra',
        'title'           => '¿Moto 0 km o usada? Qué conviene según tu caso',
        'navLabel'        => '¿Moto 0 km o usada? Qué conviene según tu caso',
        'seoTitle'        => '¿Moto 0 km o usada? Qué conviene según tu caso',
        'metaDescription' => '¿Comprar moto 0 km o usada? Compará presupuesto, garantía, cuotas, papeles, mantenimiento y reventa para decidir según tu caso.',
        'query'           => 'comprar moto 0km o usada',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => '¿Moto 0 km o usada? Qué conviene según tu caso', 'lead' => 'Presupuesto, garantía, cuotas, papeles, mantenimiento y reventa: los criterios para decidir si te conviene comprar una moto 0 km o una usada.'],
        'intro'           => [
            '¿Te conviene comprar una moto 0 km o una usada? Depende de cuánto podés gastar, para qué la vas a usar y cuánto riesgo estás dispuesto a asumir. No hay una respuesta que sirva para todos, y desconfiá de quien te diga lo contrario.',
            'En esta guía no te damos precios ni rankings. Te damos los seis criterios que conviene mirar y las preguntas que tenés que hacer en cada caso, para que decidas con tus propios números.',
        ],
        'sections'        => [
            ['h2' => '1. Tu presupuesto real', 'id' => '1-tu-presupuesto-real', 'body' => [
            'Empezá por lo que podés gastar, no por la moto que te gusta.',
            ['list' => [
                '**Si pagás al contado,** con la misma plata una usada te puede dar una moto de más cilindrada o de un tipo que en 0 km no te alcanza. Pero ese ahorro puede irse en arreglos si la moto no está bien.',
                '**Si la sacás en cuotas,** lo que importa es la cuota que podés pagar todos los meses, incluso en un mes flojo.',
                'En los dos casos, sumá lo que viene después de la compra: habilitación municipal, seguro, casco, combustible y mantenimiento. Tenés una guía para hacer esa cuenta en [cuánto cuesta mantener una moto](/guias/cuanto-cuesta-mantener-una-moto).',
            ]],
            'Para tener una idea con datos reales, compará lo que piden por el mismo modelo 0 km y usado.',
            ]],
            ['h2' => '2. Garantía', 'id' => '2-garantia', 'body' => [
            'Es una de las diferencias más grandes entre comprar una moto 0 km o usada.',
            ['list' => [
                '**En una 0 km,** preguntale al comercio qué garantía trae, por cuánto tiempo o cuántos kilómetros, qué cubre y qué no, y dónde se hacen los services. Pedí las condiciones por escrito y guardalas junto con la factura.',
                'Fijate qué te pide la garantía para mantenerse vigente, por ejemplo hacer los services en fecha y en un taller autorizado. Si el taller autorizado más cercano queda lejos, sumá ese viaje a la cuenta.',
                '**En una usada de un particular,** en general no vas a tener una garantía del vendedor como la de un comercio. Lo que te protege es revisarla bien antes de pagar.',
                '**Si comprás una usada en un comercio,** preguntá si te dan algún tipo de garantía, qué cubre y pedila por escrito.',
            ]],
            ]],
            ['h2' => '3. Cuotas y financiación', 'id' => '3-cuotas-y-financiacion', 'body' => [
            ['list' => [
                'Si querés comprar en cuotas, pedile a cada comercio la entrega, el monto de la cuota y la cantidad de cuotas. Si te interesa una usada, preguntá en el comercio si también la financian.',
                'Antes de firmar, pedí el **costo total** (entrega más todas las cuotas) y comparalo con el precio al contado. La diferencia es lo que pagás por financiarla.',
                'Preguntá qué pasa si te atrasás con una cuota.',
                'Si comprás una usada a un particular, acordá con él la forma de pago y no pagues nada, ni siquiera una seña, antes de ver la moto y los papeles.',
            ]],
            'moto.com.py no otorga créditos ni garantiza aprobación: la condición final la define el comercio o la financiera. Leé [cómo funciona comprar una moto en cuotas](/guias/comprar-moto-en-cuotas-en-paraguay).',
            ]],
            ['h2' => '4. Papeles', 'id' => '4-papeles', 'body' => [
            ['list' => [
                '**En una 0 km,** el comercio te entrega la factura y los papeles de la moto. Preguntá quién hace la primera inscripción a tu nombre, cuánto tarda y si el costo está incluido en el precio.',
                '**En una usada,** los papeles son el punto donde más problemas aparecen. Antes de pagar, confirmá que la moto esté a nombre de quien te la vende, que los números de chasis y motor coincidan con los papeles y que no tenga prenda. Leé [qué papeles tiene que tener una moto al día](/guias/papeles-de-una-moto-al-dia) y [cómo transferir una moto en Paraguay](/guias/como-transferir-una-moto-en-paraguay).',
                'Si una moto usada está muy barata y "los papeles están en trámite", no sigas hasta ver los comprobantes.',
            ]],
            ]],
            ['h2' => '5. Mantenimiento y estado', 'id' => '5-mantenimiento-y-estado', 'body' => [
            ['list' => [
                '**Una 0 km** arranca sin desgaste: cubiertas, cadena y frenos nuevos. Los primeros gastos suelen ser los services de la garantía.',
                '**Una usada** puede estar impecable o necesitar arreglos pronto. Antes de comprar, revisala con calma o llevala a un taller de tu confianza. Tenés una lista en [qué revisar antes de comprar una moto usada](/guias/que-revisar-antes-de-comprar-una-moto-usada).',
                'Con una usada, preguntá qué mantenimiento se le hizo y en qué taller. Si hay comprobantes, mejor.',
                'En los dos casos, fijate que haya repuestos y un taller que conozca el modelo en tu ciudad.',
            ]],
            ]],
            ['h2' => '6. Reventa', 'id' => '6-reventa', 'body' => [
            'Pensá en el día que la quieras vender:',
            ['list' => [
                'Una moto de una marca y modelo que se ven seguido en la calle, con repuestos fáciles de conseguir, suele ser más fácil de vender.',
                'Una moto con papeles en orden, mantenimiento con comprobantes y buen estado se vende más fácil, sea que la compraste 0 km o usada.',
                'Para ver cómo se mueven los precios de un modelo, mirá cuánto piden por ese mismo modelo de distintos años.',
            ]],
            ]],
            ['h2' => 'Comprar moto 0 km o usada: cómo decidir en tu caso', 'id' => 'comprar-moto-0-km-o-usada-como-decidir-en-tu-caso', 'body' => [
            'Hacete estas preguntas y anotá las respuestas:',
            ['ol' => [
                '**¿Cuánto puedo pagar por mes, contando todos los gastos, no sólo la cuota?**',
                '**¿Necesito que la moto ande sin problemas desde el primer día,** por ejemplo porque la uso para trabajar? Ahí la garantía de una 0 km pesa más. Si es tu caso, leé [qué moto conviene para trabajar](/guias/que-moto-conviene-para-trabajar).',
                '**¿Tengo a alguien que sepa de motos** para revisar una usada conmigo? Si no, la usada es más riesgosa.',
                '**¿Puedo pagar al contado?** Si sí, una usada bien revisada puede rendirte más. Si no, fijate qué opciones en cuotas hay para la moto que buscás.',
                '**¿Cuánto tiempo la pienso tener?** Si la vas a usar muchos años, lo que pagás de más por una 0 km se reparte en más tiempo.',
            ]],
            'Si la mayoría de tus respuestas apuntan a seguridad y previsibilidad, probablemente te convenga una 0 km. Si apuntan a gastar menos y tenés cómo revisar bien la moto, una usada puede ser una buena opción.',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['125-150-o-200-cc-cual-elegir', 'cuanto-cuesta-mantener-una-moto', 'comprar-moto-en-cuotas-en-paraguay', 'papeles-de-una-moto-al-dia'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'que-moto-conviene-para-trabajar' => [
        'group'           => 'compra',
        'title'           => 'Qué moto conviene para trabajar (delivery y ciudad)',
        'navLabel'        => 'Qué moto conviene para trabajar (delivery y ciudad)',
        'seoTitle'        => 'Qué moto conviene para trabajar (delivery y ciudad)',
        'metaDescription' => 'Qué moto conviene para delivery y trabajo en la ciudad: cómo comparar consumo, repuestos, talleres, carga, comodidad y cuotas antes de elegir.',
        'query'           => 'mejor moto para delivery paraguay',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Qué moto conviene para trabajar (delivery y ciudad)', 'lead' => 'Los criterios que importan cuando la moto es tu herramienta de trabajo: consumo, repuestos, taller cerca, carga, comodidad y cuota que podés pagar.'],
        'intro'           => [
            'Si buscás una moto para delivery en Paraguay, pensá que cada día que la moto está parada es un día que no cobrás. Por eso la pregunta no es cuál es la moto más linda, sino cuál te da menos problemas y te cuesta menos por kilómetro.',
            'No hay una "mejor moto para delivery" que sirva para todos: depende de cuántos kilómetros hacés, qué llevás, por dónde andás y cuánto podés pagar por mes. En esta guía no te vamos a dar un ranking; te damos los criterios para que compares vos, y te decimos a quién preguntarle cada dato.',
        ],
        'sections'        => [
            ['h2' => 'Cómo elegir moto para delivery: los criterios que importan', 'id' => 'como-elegir-moto-para-delivery-los-criterios-que-importan', 'body' => [
            'Estos son los siete puntos que conviene mirar antes de decidir. Anotá lo que te respondan en cada comercio o taller, así comparás con números y no de memoria.',
            ]],
            ['h2' => '1. Consumo de combustible', 'id' => '1-consumo-de-combustible', 'body' => [
            'Si hacés muchos kilómetros por día, el combustible es uno de los gastos que más vas a sentir. Anotalo junto con la cuota y el mantenimiento para ver cuál pesa más en tu caso.',
            ['list' => [
                'Preguntá el consumo en kilómetros por litro y de dónde sale ese dato: de la ficha técnica del fabricante o de alguien que usa esa moto todos los días. Los dos números pueden ser bastante distintos.',
                'Compará el consumo junto con lo que le vas a pedir a la moto. Si vas siempre cargado o salís seguido a la ruta, una moto chica va más exigida. Preguntale a un taller cómo se porta ese modelo con carga.',
                'Si ya trabajás con una moto, anotá cuánto cargás por semana y cuántos kilómetros hacés. Es el mejor dato que vas a tener.',
            ]],
            ]],
            ['h2' => '2. Repuestos que se consigan', 'id' => '2-repuestos-que-se-consigan', 'body' => [
            'Una moto que se rompe un lunes tiene que estar andando el martes. Antes de elegir:',
            ['list' => [
                'Preguntá en dos o tres casas de repuestos de tu ciudad si tienen pastillas de freno, kit de transmisión (cadena, piñón y corona), cubiertas y filtros para ese modelo, y a qué precio. Anotá las respuestas.',
                'Preguntá también si hay repuestos alternativos (no originales) y qué diferencia de precio y duración tienen.',
                'Desconfiá de un modelo que nadie en tu ciudad conoce, por más barato que sea.',
            ]],
            ]],
            ['h2' => '3. Un taller que la conozca', 'id' => '3-un-taller-que-la-conozca', 'body' => [
            'No alcanza con que haya repuestos: alguien tiene que saber arreglarla.',
            ['list' => [
                'Preguntale al taller de tu confianza qué modelos atiende seguido y cuáles le cuestan.',
                'Si es 0 km, preguntale al comercio dónde se hacen los services de la garantía y si hay un taller autorizado en tu ciudad o cerca. Si el más cercano queda lejos, sumá ese viaje a la cuenta.',
                'Pedí las condiciones de la garantía por escrito y fijate si dicen algo sobre el uso comercial o de delivery. Si no lo dicen, preguntalo antes de firmar y pedí que la respuesta quede por escrito.',
            ]],
            ]],
            ['h2' => '4. Carga: qué vas a llevar', 'id' => '4-carga-que-vas-a-llevar', 'body' => [
            'Pensá en lo que llevás un día normal, no en el mejor día.',
            ['list' => [
                '**Comida y paquetes chicos:** una moto tipo [cub o motoneta semiautomática](/motos/tipo/cub) o una [naked de uso urbano](/motos/tipo/naked) con portaequipaje y caja suele alcanzar. Fijate que el portaequipaje aguante la caja que te pide la aplicación o el comercio: la carga máxima figura en el manual o en la ficha técnica del modelo.',
                '**Bultos, garrafas o mercadería:** ahí conviene mirar un [motocarro de carga](/motos/tipo/motocarro-carga), que está pensado para eso. Preguntá la capacidad de carga, y consultá en la municipalidad donde tramitás tu registro si para manejarlo te piden un registro distinto al que ya tenés.',
                'No cargues más de lo que dice el fabricante: se gastan antes los frenos, la cadena y las cubiertas, y es peligroso.',
            ]],
            ]],
            ['h2' => '5. Comodidad para muchas horas', 'id' => '5-comodidad-para-muchas-horas', 'body' => [
            'Si vas a estar arriba de la moto ocho horas o más:',
            ['list' => [
                'Probala antes. Sentate, fijate si llegás bien al piso y si el asiento te aguanta un rato.',
                'Mirá la posición de manejo: si vas muy inclinado hacia adelante, al final del día lo vas a sentir.',
                'Preguntá si el modelo trae arranque eléctrico y si los cambios son manuales o semiautomáticos. En el tráfico de la ciudad hace diferencia.',
                'La suspensión importa si tus calles tienen empedrado o baches.',
            ]],
            ]],
            ['h2' => '6. La cuota que podés pagar', 'id' => '6-la-cuota-que-podes-pagar', 'body' => [
            'Muchos arrancan a trabajar con una moto en cuotas. Antes de firmar:',
            ['list' => [
                'Pedí el **costo total**: entrega más todas las cuotas. Comparalo con el precio al contado.',
                'Hacé la cuenta de lo que te queda por mes: lo que ganás, menos combustible, mantenimiento y la cuota. Si no cierra con un mes flojo, es mucha cuota.',
                'Preguntá qué pasa si te atrasás un mes.',
            ]],
            'En moto.com.py no calculamos ni prometemos cuotas, no otorgamos créditos ni garantizamos la aprobación: la condición final la define el comercio o la financiera. Tenés más detalle en [cómo funciona comprar una moto en cuotas](/guias/comprar-moto-en-cuotas-en-paraguay).',
            ]],
            ['h2' => '7. 0 km o usada', 'id' => '7-0-km-o-usada', 'body' => [
            'Una usada cuesta menos al principio, pero si la vas a exprimir, fijate bien el estado del motor, la cadena y los frenos. Una 0 km trae garantía, pero una cuota más alta. No hay una respuesta única: hacé la cuenta con los números que te den. Si estás entre las dos, leé [moto 0 km o usada: qué conviene según tu caso](/guias/moto-0-km-o-usada).',
            ]],
            ['h2' => 'Antes de salir a trabajar', 'id' => 'antes-de-salir-a-trabajar', 'body' => [
            'Si la moto es tu herramienta, tenerla en regla también es parte del trabajo. Antes de tomar el primer pedido, revisá:',
            ['list' => [
                'Los papeles de la moto y la habilitación municipal al día. Si no sabés cuáles son, mirá [qué papeles tiene que tener una moto al día](/guias/papeles-de-una-moto-al-dia).',
                'Tu registro vigente. Si vas a cobrar por llevar cosas, consultá en la oficina de registros de tu municipalidad qué registro te corresponde para ese trabajo antes de empezar.',
                'Un seguro que te cubra si tenés un accidente con otra persona. Leé [qué cubre un seguro contra terceros](/guias/seguro-contra-terceros-para-motos).',
                'Casco puesto, siempre, aunque sea una entrega de dos cuadras.',
            ]],
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['125-150-o-200-cc-cual-elegir', 'cuanto-cuesta-mantener-una-moto', 'que-revisar-antes-de-comprar-una-moto-usada', 'comprar-moto-en-cuotas-en-paraguay'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'que-revisar-antes-de-comprar-una-moto-usada' => [
        'group'           => 'compra',
        'title'           => 'Qué revisar antes de comprar una moto usada (checklist)',
        'navLabel'        => 'Qué revisar antes de comprar una moto usada (checklist)',
        'seoTitle'        => 'Qué revisar antes de comprar una moto usada (checklist)',
        'metaDescription' => 'Qué revisar en una moto usada antes de comprarla: papeles, chasis y motor, arranque en frío, cadena, cubiertas, frenos y prueba. Checklist paso a paso.',
        'query'           => 'que revisar moto usada',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Qué revisar antes de comprar una moto usada (checklist)', 'lead' => 'Un checklist para llevar cuando vas a ver una moto usada: papeles, números de chasis y motor, arranque en frío, pérdidas, cadena, cubiertas, frenos y prueba de manejo.'],
        'intro'           => [
            'Una moto usada puede ser una buena compra o un problema caro. La diferencia casi siempre está en lo que revisaste antes de pagar. Este checklist te sirve para llevarlo en el celular cuando vas a ver una moto.',
            'No reemplaza a un mecánico: si no te sentís seguro, llevá a alguien de un taller de confianza.',
        ],
        'sections'        => [
            ['h2' => 'Antes de ir', 'id' => 'antes-de-ir', 'body' => [
            ['list' => [
                'Pedile al vendedor que **no encienda la moto antes de que llegues**. Querés verla arrancar en frío.',
                'Pedile fotos de los papeles o, por lo menos, que te confirme que están a su nombre.',
                'Acordá verla de día, en un lugar donde puedas mirarla con calma.',
                'No mandes plata por adelantado para "reservarla". Leé [cómo comprar una moto usada sin que te estafen](/guias/como-comprar-una-moto-usada-sin-que-te-estafen).',
            ]],
            ]],
            ['h2' => '1. Los papeles', 'id' => '1-los-papeles', 'body' => [
            ['list' => [
                'Los papeles de la moto están a nombre de quien te la vende.',
                'El nombre coincide con su cédula de identidad.',
                'La habilitación municipal está al día.',
                'No tiene prenda, embargo ni deudas pendientes. Eso se confirma con un informe del Registro de Automotores: preguntá en la oficina cómo pedirlo y cuánto cuesta hoy.',
            ]],
            'Tenés el detalle en [qué papeles tiene que tener una moto al día](/guias/papeles-de-una-moto-al-dia) y en [cómo transferir una moto en Paraguay](/guias/como-transferir-una-moto-en-paraguay).',
            ]],
            ['h2' => '2. Números de chasis y de motor', 'id' => '2-numeros-de-chasis-y-de-motor', 'body' => [
            ['list' => [
                'El número de chasis grabado en el cuadro es igual al de los papeles.',
                'El número de motor grabado en el motor es igual al de los papeles.',
                'Ninguno de los dos está limado, repintado, soldado o tapado con calcomanías.',
            ]],
            'Si algo no coincide, no sigas, por más que el precio te guste. Si no encontrás dónde están grabados los números, el manual de la moto o un taller de la marca te lo muestran.',
            ]],
            ['h2' => '3. Arranque en frío', 'id' => '3-arranque-en-frio', 'body' => [
            ['list' => [
                'Tocá el motor antes de encenderlo: tiene que estar frío.',
                'Arranca sin tener que insistir mucho, con el arranque eléctrico y con la patada si la tiene.',
                'El ralentí queda parejo, sin que se apague.',
                'No hace ruidos metálicos, golpeteos ni chirridos raros.',
                'No sale humo azulado ni humo blanco espeso y persistente por el escape.',
            ]],
            'Un motor que sólo arranca "si ya estaba caliente" merece una revisión en el taller antes de comprar.',
            ]],
            ['h2' => '4. Pérdidas', 'id' => '4-perdidas', 'body' => [
            ['list' => [
                'No hay aceite debajo de la moto ni en el motor.',
                'Las barras de la horquilla delantera están limpias, sin aceite (si tienen aceite, los retenes pueden estar gastados).',
                'El amortiguador trasero no pierde.',
                'No hay olor a nafta ni goteo cerca del tanque o del carburador.',
            ]],
            ]],
            ['h2' => '5. Cadena, corona y piñón', 'id' => '5-cadena-corona-y-pinon', 'body' => [
            ['list' => [
                'La cadena no está floja de más ni oxidada.',
                'Los dientes de la corona no están puntiagudos ni torcidos.',
                'Si tirás de la cadena hacia atrás en la corona y se separa mucho, está estirada.',
            ]],
            'Si hay que cambiar el kit de arrastre, es un gasto que conviene descontar del precio. Pedí el precio en una casa de repuestos o en un taller antes de cerrar el trato.',
            ]],
            ['h2' => '6. Cubiertas', 'id' => '6-cubiertas', 'body' => [
            ['list' => [
                'Les queda dibujo, parejo en todo el ancho.',
                'No tienen grietas, cortes ni bultos en los costados.',
                'Fijate la fecha de fabricación grabada en el costado: una cubierta vieja se endurece aunque tenga dibujo. Si no sabés leer esa fecha, en una gomería te la leen en un minuto y te dicen si conviene cambiarla.',
            ]],
            ]],
            ['h2' => '7. Frenos', 'id' => '7-frenos', 'body' => [
            ['list' => [
                'La palanca y el pedal frenan firme, sin irse hasta el fondo.',
                'Las pastillas o las cintas tienen material.',
                'El disco no tiene surcos profundos ni está torcido.',
                'Si tiene freno hidráulico, el líquido no está oscuro ni por debajo del mínimo.',
            ]],
            ]],
            ['h2' => '8. Suspensión y dirección', 'id' => '8-suspension-y-direccion', 'body' => [
            ['list' => [
                'Al apretar la moto adelante, la horquilla baja y sube suave, sin golpear.',
                'Atrás pasa lo mismo con el amortiguador.',
                'El manubrio gira de lado a lado sin trabarse ni hacer "clac" en el centro.',
                'El cuadro no tiene soldaduras raras ni partes torcidas, señal de un choque.',
            ]],
            ]],
            ['h2' => '9. Parte eléctrica', 'id' => '9-parte-electrica', 'body' => [
            ['list' => [
                'Funcionan la luz baja, la alta, la de freno (con palanca y con pedal) y los giros.',
                'Funciona la bocina.',
                'El tablero marca: velocímetro, cuentakilómetros y testigos.',
                'La batería arranca la moto sin quedarse corta.',
            ]],
            ]],
            ['h2' => '10. Kilometraje y estado general', 'id' => '10-kilometraje-y-estado-general', 'body' => [
            ['list' => [
                'Los kilómetros del tablero tienen sentido con el desgaste de puños, pedales, asiento y cubiertas.',
                'El vendedor te muestra comprobantes de mantenimiento o te dice en qué taller se atendía.',
            ]],
            ]],
            ['h2' => '11. Prueba de manejo', 'id' => '11-prueba-de-manejo', 'body' => [
            'Andá con casco y con tu registro, y con el vendedor presente.',
            ['list' => [
                'Las marchas entran bien, sin saltar ni hacer ruido.',
                'El embrague no patina: al acelerar, la moto responde y no sólo sube el ruido del motor.',
                'Frena derecha, sin tirar para un lado.',
                'Después de la prueba, volvé a mirar debajo por si aparecieron pérdidas.',
            ]],
            ]],
            ['h2' => 'Si algo no te cierra', 'id' => 'si-algo-no-te-cierra', 'body' => [
            'Una falla no siempre significa "no la compres": puede ser un arreglo que se descuenta del precio. Lo que no se negocia son los papeles y los números de chasis y motor.',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['como-comprar-una-moto-usada-sin-que-te-estafen', 'papeles-de-una-moto-al-dia', 'como-transferir-una-moto-en-paraguay'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'seguro-contra-terceros-para-motos' => [
        'group'           => 'compra',
        'title'           => 'Seguro contra terceros para motos: qué cubre',
        'navLabel'        => 'Seguro contra terceros para motos: qué cubre',
        'seoTitle'        => 'Seguro contra terceros para motos: qué cubre',
        'metaDescription' => 'Seguro contra terceros para motos en Paraguay: qué suele cubrir, qué no, en qué se diferencia de una cobertura amplia y qué preguntar antes de firmar.',
        'query'           => 'seguro moto paraguay',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Seguro contra terceros para motos: qué cubre', 'lead' => 'Qué suele cubrir un seguro contra terceros, en qué se diferencia de una cobertura más amplia y qué preguntarle a la aseguradora antes de firmar.'],
        'intro'           => [
            'Cuando comprás una moto en Paraguay, tarde o temprano aparece la pregunta del seguro. Mucha gente empieza por el seguro contra terceros, pero pocos saben bien qué cubre y qué no hasta el día que lo necesitan.',
            'Esta guía te explica cómo funciona este tipo de seguro para que llegues a la aseguradora sabiendo qué preguntar. No te recomendamos un seguro ni una aseguradora: cada póliza es distinta y lo que vale es lo que dice la tuya.',
        ],
        'sections'        => [
            ['h2' => 'Qué es un seguro contra terceros', 'id' => 'que-es-un-seguro-contra-terceros', 'body' => [
            'Un seguro contra terceros cubre, en general, los daños que vos le causás a otra persona o a sus cosas mientras manejás tu moto: por ejemplo, si chocás un auto o lastimás a un peatón. El "tercero" es el otro, no vos ni tu moto. Qué daños entran y hasta qué monto lo dice cada póliza.',
            'Lo que un seguro contra terceros, en general, **no** está pensado para cubrir:',
            ['list' => [
                'Los daños de tu propia moto en un choque.',
                'El robo o el hurto de tu moto.',
                'Tus propios gastos médicos si te lastimás.',
            ]],
            'Algunas pólizas pueden sumar coberturas extra, y otras no. Por eso lo primero es leer las condiciones de la póliza, no el folleto, y preguntar por cada uno de estos puntos.',
            ]],
            ['h2' => 'En qué se diferencia de una cobertura más amplia', 'id' => 'en-que-se-diferencia-de-una-cobertura-mas-amplia', 'body' => [
            'Una cobertura más amplia suma, además de los terceros, protección para tu propia moto: por ejemplo, daños por choque, robo o incendio, según el plan. El nombre comercial cambia de una aseguradora a otra; lo que importa es la lista de coberturas que figura en la póliza.',
            'La diferencia práctica:',
            ['list' => [
                '**Contra terceros:** protege tu bolsillo frente a lo que le hacés a otro. No te devuelve la moto si te la roban.',
                '**Cobertura amplia:** protege también la moto. Preguntá cuánto más cuesta y si tiene condiciones como franquicia, antigüedad máxima de la moto o inspección previa, sobre todo si la moto es usada.',
            ]],
            'Si la compraste en cuotas, preguntá a la financiera o al comercio si te exigen algún seguro mientras la estás pagando, y cuál. Si ya lo incluyen en la cuota, pedí la póliza para saber qué cubre.',
            ]],
            ['h2' => '¿Es obligatorio el seguro de moto en Paraguay?', 'id' => 'es-obligatorio-el-seguro-de-moto-en-paraguay', 'body' => [
            'Si hay un seguro obligatorio vigente para motos es un dato legal, y los datos legales se confirman en la fuente. Antes de salir a manejar, consultá en la Superintendencia de Seguros del Banco Central del Paraguay o preguntale a tu aseguradora si hay un seguro obligatorio vigente para motos y qué te pueden pedir en un control de tránsito.',
            'Sea obligatorio o no, la pregunta útil es otra: ¿podés pagar vos solo el daño si lastimás a alguien o chocás un auto? Si la respuesta es no, el seguro contra terceros es la cobertura que responde a ese riesgo.',
            ]],
            ['h2' => 'Qué preguntarle a la aseguradora', 'id' => 'que-preguntarle-a-la-aseguradora', 'body' => [
            'Antes de firmar, pedí las condiciones por escrito y preguntá:',
            ['ol' => [
                '**¿Qué cubre exactamente?** Daños a otras personas, daños a cosas de otros, gastos médicos de terceros, y si hay algo para vos.',
                '**¿Hasta qué monto?** Toda póliza tiene un tope. Preguntá el monto máximo por cada tipo de daño.',
                '**¿Hay franquicia?** Es la parte del daño que pagás vos antes de que pague el seguro.',
                '**¿Qué casos no cubre?** Preguntá, por ejemplo, qué pasa si manejás sin licencia, sin casco o con alcohol, y si cubre el uso de la moto para trabajar cuando la póliza es de uso particular. Si hacés delivery, decilo.',
                '**¿Cómo se hace el reclamo?** A qué número llamás, en cuánto tiempo tenés que avisar y qué papeles te van a pedir.',
                '**¿Cuánto cuesta y cómo se paga?** Si es anual, mensual o en cuotas, y qué pasa si te atrasás.',
                '**¿La aseguradora está habilitada?** Pedile los datos de la empresa y confirmalos con la Superintendencia de Seguros del Banco Central del Paraguay antes de pagar.',
            ]],
            'No te guíes sólo por el precio: una póliza barata con un tope bajo o muchas exclusiones puede no servirte cuando la necesitás.',
            ]],
            ['h2' => 'Cuánto cuesta', 'id' => 'cuanto-cuesta', 'body' => [
            'No te podemos dar un número: depende de la aseguradora, del tipo de cobertura, de la moto (cilindrada, año, valor), del uso y a veces de la ciudad. Pedí dos o tres cotizaciones con la misma cobertura y los mismos topes para poder compararlas de verdad.',
            'Cuando tengas el precio, pasalo a monto mensual y sumalo a tus otros gastos fijos: combustible, service y habilitación.',
            ]],
            ['h2' => 'Si tenés un choque', 'id' => 'si-tenes-un-choque', 'body' => [
            'Tené a mano el número de la aseguradora y los datos de tu póliza. Después de un choque, avisá a la aseguradora en el plazo que diga tu póliza y guardá todo lo que te sirva para el reclamo: fotos del lugar y de los vehículos, datos de la otra persona y de testigos. Qué papeles te pide cada aseguradora preguntalo al contratar, no el día del choque.',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['comprar-moto-en-cuotas-en-paraguay', 'cuanto-cuesta-mantener-una-moto'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'como-sacar-buenas-fotos-para-vender-tu-moto' => [
        'group'           => 'compra',
        'title'           => 'Cómo sacar buenas fotos para vender tu moto',
        'navLabel'        => 'Cómo sacar buenas fotos para vender tu moto',
        'seoTitle'        => 'Cómo sacar buenas fotos para vender tu moto',
        'metaDescription' => 'Cómo vender tu moto más rápido: fotos con buena luz, los ángulos que busca el comprador, una descripción clara y un precio honesto. Guía práctica.',
        'query'           => 'como vender mi moto rapido',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Cómo sacar buenas fotos para vender tu moto', 'lead' => 'Luz, ángulos y detalles que tenés que mostrar, más cómo escribir una buena descripción y poner un precio honesto para que te escriban compradores en serio.'],
        'intro'           => [
            'Si te preguntás cómo vender tu moto rápido, empezá por las fotos: cuando alguien busca una moto, es lo primero que ve. Si no se entiende cómo está la moto, pasa de largo aunque el precio sea bueno. Nadie puede prometerte que tu moto se venda en un plazo determinado, pero unas fotos claras, una descripción completa y un precio honesto hacen que te escriban compradores en serio y no curiosos.',
            'No necesitás una cámara profesional: alcanza con el celular, buena luz y un poco de paciencia.',
        ],
        'sections'        => [
            ['h2' => 'Antes de sacar la primera foto', 'id' => 'antes-de-sacar-la-primera-foto', 'body' => [
            ['list' => [
                '**Lavá la moto.** Barro, polvo o grasa hacen que parezca descuidada aunque no lo esté.',
                '**Elegí un fondo ordenado:** una pared lisa, un portón o un espacio abierto. Sacá del cuadro baldes, bolsas y otras motos.',
                '**Limpiá la lente del celular.** Una lente con marcas de dedos deja todo borroso.',
                '**Enderezá el manubrio** y, si tiene caballete central, usalo para que la moto quede derecha.',
            ]],
            ]],
            ['h2' => 'La luz', 'id' => 'la-luz', 'body' => [
            ['list' => [
                'Sacá las fotos de día, con luz natural. A la mañana temprano o a la tarde la luz es más pareja.',
                'Si el sol pega muy fuerte, poné la moto a la sombra: evitás reflejos y sombras duras.',
                'No saques la foto contra el sol, porque la moto queda oscura.',
                'Evitá el flash y las fotos de noche con la luz de la calle.',
            ]],
            ]],
            ['h2' => 'Las fotos que busca el comprador', 'id' => 'las-fotos-que-busca-el-comprador', 'body' => [
            'La primera foto es la que decide si alguien abre tu aviso. Elegí para ese lugar la foto más clara de la moto entera.',
            'Estas son las fotos que no pueden faltar:',
            ['ol' => [
                '**De costado, la moto entera.** Es la mejor portada: se ve el tipo de moto, el estado general y las cubiertas. Sacala a la altura del motor, no desde arriba.',
                '**Del otro costado.** El comprador quiere ver los dos lados, sobre todo si uno tiene raspones.',
                '**De frente**, con el faro y el guardabarros.',
                '**De atrás**, con la luz trasera y la chapa.',
                '**El tablero**, con el kilometraje que se lea bien. Si podés, con la moto encendida para que se vean las luces del tablero.',
                '**El motor**, de cerca y del lado donde se ven mejor el cilindro y la cadena.',
                '**Las cubiertas**, para que se vea cuánto dibujo les queda.',
                '**Los detalles**: asiento, escape, frenos, y cualquier accesorio que suma.',
            ]],
            'Sacá las fotos con el celular en horizontal y con la moto ocupando casi todo el cuadro.',
            ]],
            ['h2' => 'Mostrá lo que tiene, también lo malo', 'id' => 'mostra-lo-que-tiene-tambien-lo-malo', 'body' => [
            'Si la moto tiene un raspón, un plástico roto o el asiento gastado, sacale una foto. El comprador lo va a ver igual cuando vaya, y si no lo mostraste antes, pierde la confianza y se va. Mostrarlo de entrada te ahorra viajes y regateos al final.',
            ]],
            ['h2' => 'Fotos que conviene evitar', 'id' => 'fotos-que-conviene-evitar', 'body' => [
            ['list' => [
                '**Fotos de otro sitio o de otra moto.** Tienen que ser fotos de tu moto, sin marcas de agua ajenas.',
                '**Fotos de catálogo** de una moto usada. Muestran una moto nueva que no es la tuya, y el comprador se da cuenta en cuanto la ve.',
                '**Fotos con texto encima.** Tapan la moto. Los datos van en la descripción.',
            ]],
            ]],
            ['h2' => 'Una descripción que responda las preguntas', 'id' => 'una-descripcion-que-responda-las-preguntas', 'body' => [
            'Una buena descripción te evita contestar lo mismo diez veces por WhatsApp. Contá:',
            ['list' => [
                'Año, kilometraje y cilindrada, iguales a los de los papeles.',
                'Si sos el primer dueño o cuántos tuvo.',
                'Qué mantenimiento le hiciste y en qué taller, si lo sabés.',
                'Qué tiene que arreglar, si tiene algo.',
                'Si los papeles están al día y a tu nombre. Si no sabés qué papeles tiene que tener, leé [qué papeles tiene que tener una moto al día](/guias/papeles-de-una-moto-al-dia).',
                'Por qué la vendés, si querés contarlo.',
            ]],
            ]],
            ['h2' => 'Un precio honesto para vender tu moto más rápido', 'id' => 'un-precio-honesto-para-vender-tu-moto-mas-rapido', 'body' => [
            'El precio es lo que más filtra. Antes de ponerlo, compará con avisos de motos parecidas: buscá la misma marca y modelo, y fijate en las que tengan un año y un kilometraje cercanos a los de la tuya. Mirá varias, no una sola, y tené en cuenta el estado de cada una y si los papeles están al día. Tenés el método paso a paso en [cuánto vale mi moto usada](/guias/cuanto-vale-mi-moto-usada).',
            ['list' => [
                'Un precio muy alto hace que nadie te escriba.',
                'Un precio muy bajo despierta desconfianza: el comprador piensa que algo anda mal con la moto o con los papeles.',
                'Si aceptás negociar o recibís otra moto como parte de pago, decilo en el aviso: ahorra mensajes.',
            ]],
            ]],
            ['h2' => 'Antes de la visita', 'id' => 'antes-de-la-visita', 'body' => [
            'Cuando alguien quiera ver la moto, tené los papeles a mano y acordá un lugar y un horario con luz de día. Si se concreta la venta, hacé la transferencia como corresponde: leé [cómo transferir una moto en Paraguay](/guias/como-transferir-una-moto-en-paraguay).',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['papeles-de-una-moto-al-dia', 'cuanto-vale-mi-moto-usada', 'como-transferir-una-moto-en-paraguay'],
        'quiz'            => null,
        'sources'         => [],
    ],
    /* == B2 precios, B4 reparacion == */
    'moto-gasta-mucha-nafta' => [
        'group'           => 'reparacion',
        'title'           => 'Mi moto gasta mucha nafta: causas y soluciones',
        'navLabel'        => 'Mi moto gasta mucha nafta: causas y soluciones',
        'seoTitle'        => 'Mi moto gasta mucha nafta: causas y soluciones',
        'metaDescription' => '¿Tu moto gasta mucha nafta? Cómo medir el consumo real, las causas más comunes (cubiertas, filtro, carburación, frenos) y qué podés corregir vos.',
        'query'           => 'mi moto gasta mucha nafta',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Mi moto gasta mucha nafta: causas y soluciones', 'lead' => 'Cómo medir el consumo real de tu moto, las causas más comunes de que gaste de más y qué podés corregir sin ir al taller.'],
        'intro'           => [
            'Antes de gastar en el taller, medí. Muchas veces la moto consume lo normal y lo que cambió es el recorrido, la carga o el precio de la nafta. Si de verdad gasta de más, hay varias causas que podés revisar en casa.',
        ],
        'sections'        => [
            ['h2' => 'Medí el consumo real', 'id' => 'medi-el-consumo-real', 'body' => [
            ['ol' => [
                'Llená el tanque hasta un punto que puedas repetir y anotá el kilometraje.',
                'Usá la moto normalmente, por lo menos medio tanque.',
                'Volvé a llenar hasta el mismo punto, en la misma estación si podés.',
                'Dividí los kilómetros que hiciste por los litros que cargaste. Ese es tu consumo en kilómetros por litro.',
                'Repetilo dos o tres veces y sacá un promedio. Una sola medición engaña.',
            ]],
            'Compará con tus propias mediciones anteriores o con lo que declara el fabricante, sabiendo que en la calle siempre rinde menos.',
            ]],
            ['h2' => 'Lo que podés revisar vos', 'id' => 'lo-que-podes-revisar-vos', 'body' => [
            '**Cubiertas con poca presión**',
            'Es la causa más común y la más barata de corregir. Una cubierta baja frena la moto todo el tiempo. Medí la presión en frío, una vez por semana, y poné la que indica el manual o la calcomanía de la moto.',
            '**Freno que queda agarrado**',
            'Levantá cada rueda y hacela girar. Tiene que dar vueltas libre. Si frena sola, regulá el freno o llevala a revisar.',
            '**Cadena seca, floja o demasiado tensa**',
            'La cadena en mal estado se lleva parte de la fuerza del motor. Mirá [cómo tensar la cadena de la moto](/guias/como-tensar-la-cadena-de-la-moto).',
            '**Filtro de aire sucio**',
            'Con el polvo de los caminos de tierra se tapa rápido. Si el motor no respira, la mezcla se carga de nafta. Según el modelo, el filtro se limpia o se cambia. Fijate en el manual cuál tenés.',
            '**Pérdidas**',
            'Mirá debajo de la moto después de que estuvo parada, y revisá las mangueras y el carburador. Si sentís olor a nafta con la moto apagada, no la guardes en un lugar cerrado y llevala a arreglar cuanto antes.',
            ]],
            ['h2' => 'Lo que conviene que mire un taller', 'id' => 'lo-que-conviene-que-mire-un-taller', 'body' => [
            ['list' => [
                '**Carburador sucio o mal regulado.** La señal es humo negro, bujía con hollín y olor fuerte a nafta.',
                '**Bujía gastada.** Quema mal la mezcla. Es barata, cambiala según el manual.',
                '**Embrague que patina.** El motor sube de vueltas, pero la moto no acelera igual.',
                '**Válvulas fuera de regulación o motor gastado.** Suele venir con pérdida de fuerza o consumo de aceite.',
                '**Sensor o inyector con falla,** en las motos con inyección.',
            ]],
            'Pedí que te digan qué encontraron y volvé a medir el consumo después del arreglo. Es la única forma de saber si sirvió.',
            ]],
            ['h2' => 'Tu forma de manejar también cuenta', 'id' => 'tu-forma-de-manejar-tambien-cuenta', 'body' => [
            ['list' => [
                'Salí suave. Acelerar a fondo en cada semáforo es lo que más gasta en la ciudad.',
                'Poné el cambio más alto apenas el motor lo permita, sin que tiemble.',
                'En la ruta, bajar un poco la velocidad ahorra mucho. A más velocidad, el viento frena cada vez más.',
                'Apagá el motor si vas a esperar más de un par de minutos.',
                'Sacá el baúl o la caja cuando no los usás: pesan y frenan con el viento.',
                'Juntá los mandados en una sola vuelta. En frío, el motor gasta más.',
            ]],
            ]],
            ['h2' => '¿Y si simplemente es la moto?', 'id' => 'y-si-simplemente-es-la-moto', 'body' => [
            'Una moto más grande o más pesada gasta más, aunque esté perfecta. Si hacés muchos kilómetros por día, puede convenirte una cilindrada menor. Lo explicamos en [125, 150 o 200 cc: cuál te sirve](/guias/125-150-o-200-cc-cual-elegir), y para ver cuánto pesa la nafta en tu mes, usá la cuenta de [cuánto cuesta mantener una moto](/guias/cuanto-cuesta-mantener-una-moto).',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['cuanto-cuesta-mantener-una-moto', 'como-tensar-la-cadena-de-la-moto', 'moto-recalienta', '125-150-o-200-cc-cual-elegir'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'moto-no-arranca' => [
        'group'           => 'reparacion',
        'title'           => 'Mi moto no arranca: qué revisar paso a paso',
        'navLabel'        => 'Mi moto no arranca: qué revisar paso a paso',
        'seoTitle'        => 'Mi moto no arranca: qué revisar paso a paso',
        'metaDescription' => 'Mi moto no arranca: qué revisar paso a paso según si el arranque gira, hace clic o no hace nada. Batería, bujía, nafta, ahogue y cuándo ir al taller.',
        'query'           => 'mi moto no arranca',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Mi moto no arranca: qué revisar paso a paso', 'lead' => 'Qué mirar primero cuando la moto no enciende, según si el arranque gira, hace clic o no hace nada, y cuándo conviene llevarla al taller.'],
        'intro'           => [
            'Cuando la moto no arranca, casi siempre le falta una de tres cosas: corriente, nafta o chispa. Antes de llamar a un taller, seguí este orden. Empieza por lo más simple, y varias veces se resuelve ahí.',
        ],
        'sections'        => [
            ['h2' => 'Primero, lo obvio', 'id' => 'primero-lo-obvio', 'body' => [
            ['list' => [
                '**El botón rojo de corte de motor.** Está en el manubrio, a la derecha. Si alguien lo tocó, el motor no enciende.',
                '**La nafta.** Mové la moto y escuchá el tanque. El marcador puede fallar.',
                '**La llave de paso.** Si tu moto tiene una debajo del tanque, fijate que esté abierta o en reserva.',
                '**Punto muerto.** Buscá la luz verde. Muchas motos no arrancan con un cambio puesto si no apretás el embrague.',
                '**La pata lateral.** En algunos modelos, si está baja corta el encendido.',
            ]],
            ]],
            ['h2' => 'Qué hace la moto cuando apretás el arranque', 'id' => 'que-hace-la-moto-cuando-apretas-el-arranque', 'body' => [
            '**No hace nada o hace un clic**',
            'Apunta a la batería o a sus conexiones. Prendé la luz: si está débil o se apaga al apretar el arranque, la batería está descargada. Mirá los bornes. Si están flojos o con polvo blanco o verde, limpialos y ajustalos con la moto apagada. Si las luces están fuertes y sólo hace clic, puede ser el relé o el burro de arranque.',
            'Si tiene pedal, probá con la patada. Si así enciende, el motor está bien y el problema es eléctrico.',
            '**Gira, pero no enciende**',
            'El arranque funciona, así que falta nafta o chispa. Si sentís olor fuerte a nafta, el motor puede estar ahogado: esperá unos minutos, no uses el cebador y probá con el acelerador abierto.',
            'Si no hay olor a nafta, puede que no esté llegando: filtro tapado, llave cerrada o carburador sucio. Pasa seguido en motos que estuvieron paradas varias semanas.',
            '**Enciende y se apaga**',
            'Suele ser falta de nafta, el cebador mal puesto con el motor frío, o el ralentí muy bajo. Si sólo se apaga cuando está caliente, llevala a revisar.',
            ]],
            ['h2' => 'La bujía', 'id' => 'la-bujia', 'body' => [
            'Si tenés la llave para sacarla, la bujía te dice bastante. Hacelo con el motor frío.',
            ['list' => [
                '**Mojada de nafta:** el motor está ahogado o no hay chispa. Secala y volvé a probar.',
                '**Negra y con hollín:** entra demasiada nafta o poco aire. Mirá el filtro de aire.',
                '**Con aceite:** el motor quema aceite. Es para el taller.',
                '**Color marrón claro:** está bien.',
            ]],
            'Si está gastada o rajada, cambiala por la que indica el manual. Es un repuesto barato.',
            ]],
            ['h2' => 'Después de la lluvia o de lavarla', 'id' => 'despues-de-la-lluvia-o-de-lavarla', 'body' => [
            'El agua en el capuchón de la bujía o en las conexiones corta la chispa. Secá esa zona con un trapo y dejá la moto un rato al sol. Si cruzaste agua profunda, no insistas con el arranque: si entró agua al motor, girarlo lo puede romper. Llevala al taller.',
            ]],
            ['h2' => 'Si estuvo guardada mucho tiempo', 'id' => 'si-estuvo-guardada-mucho-tiempo', 'body' => [
            'La batería se descarga sola y la nafta vieja ensucia el carburador. Cargá la batería, cambiá la nafta y probá otra vez. Si no arranca, lo más probable es que haya que limpiar el carburador o los inyectores.',
            ]],
            ['h2' => 'Qué no hacer', 'id' => 'que-no-hacer', 'body' => [
            ['list' => [
                'No aprietes el arranque sin parar. Probá unos segundos, esperá y repetí. Si no, terminás la batería y recalentás el burro.',
                'No le eches nafta directamente al motor.',
                'No busques la chispa cerca del tanque o de nafta derramada.',
            ]],
            ]],
            ['h2' => 'Cuándo llevarla al taller', 'id' => 'cuando-llevarla-al-taller', 'body' => [
            ['list' => [
                'Cargaste la batería y se descarga de nuevo al día siguiente.',
                'Se quema un fusible apenas lo cambiás.',
                'El motor hace un ruido metálico o la patada no ofrece resistencia.',
                'Tiene inyección y queda prendida la luz de falla.',
            ]],
            'Contale al mecánico qué hace cuando apretás el arranque, si fue con frío o caliente y qué probaste. Le ahorra tiempo a él y plata a vos.',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['moto-gasta-mucha-nafta', 'moto-recalienta', 'cuanto-cuesta-mantener-una-moto', 'que-revisar-antes-de-comprar-una-moto-usada'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'moto-recalienta' => [
        'group'           => 'reparacion',
        'title'           => 'La moto recalienta: causas y qué hacer',
        'navLabel'        => 'La moto recalienta: causas y qué hacer',
        'seoTitle'        => 'La moto recalienta: causas y qué hacer',
        'metaDescription' => '¿Tu moto recalienta? Señales, qué hacer en el momento y las causas más comunes: aceite, aire, tránsito, mezcla y radiador. Cuándo ir al taller.',
        'query'           => 'moto recalienta',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'La moto recalienta: causas y qué hacer', 'lead' => 'Cómo darte cuenta de que el motor está recalentando, qué hacer en el momento y qué revisar para que no vuelva a pasar con nuestro calor.'],
        'intro'           => [
            'Todo motor trabaja caliente, y en verano más. El problema es cuando pierde fuerza, hace ruidos o se apaga por el calor. Si pasa seguido, algo está mal, y seguir andando así puede terminar en un motor fundido.',
        ],
        'sections'        => [
            ['h2' => 'Cómo saber si está recalentando', 'id' => 'como-saber-si-esta-recalentando', 'body' => [
            ['list' => [
                'Pierde fuerza en subidas o después de un rato en el tránsito.',
                'Se escucha un golpeteo metálico al acelerar.',
                'Se apaga caliente y no arranca hasta que se enfría.',
                'Sentís olor a quemado o más calor del normal en las piernas.',
                'En las motos con radiador, sube el marcador de temperatura o se prende la luz.',
            ]],
            'Que el motor queme si lo tocás es normal. No te sirve como prueba.',
            ]],
            ['h2' => 'Qué hacer en el momento', 'id' => 'que-hacer-en-el-momento', 'body' => [
            ['ol' => [
                'Pará en un lugar seguro y a la sombra, y apagá el motor.',
                'Dejalo enfriar solo. **No le tires agua:** el cambio brusco puede rajar el cilindro.',
                'Si tiene radiador, **no abras la tapa caliente.** El líquido sale a presión y quema.',
                'Cuando esté frío, mirá el nivel de aceite y, si corresponde, el de refrigerante.',
                'Si el aceite está bajo, no sigas hasta completarlo.',
            ]],
            ]],
            ['h2' => 'Las causas más comunes', 'id' => 'las-causas-mas-comunes', 'body' => [
            '**Poco aceite o aceite vencido**',
            'El aceite no sólo lubrica: también saca calor. Es lo primero que hay que mirar. Si está negro, muy líquido o por debajo del mínimo, cambialo. Tenés el paso a paso en [cambio de aceite de la moto](/guias/cambio-de-aceite-de-la-moto).',
            '**El aire no circula**',
            'La mayoría de las motos chicas se enfrían con el aire que pasa por las aletas del motor. Si están tapadas con barro o grasa, no enfrían. Limpialas en frío. Tampoco le pongas protectores o plásticos que tapen el motor.',
            '**Mucho tiempo parado con el motor prendido**',
            'En un embotellamiento no entra aire. Si vas a estar detenido más de un par de minutos, apagala.',
            '**Mezcla pobre**',
            'Si entra poca nafta para el aire que recibe, el motor quema más caliente. Puede venir de un carburador sucio, una entrada de aire o un escape cambiado sin ajustar la carburación. Lo regula un taller.',
            '**Mucha exigencia**',
            'Ir a fondo por mucho tiempo, con dos personas o con carga, calienta de más un motor chico. Bajá la velocidad y hacé paradas.',
            '**Freno que roza**',
            'Si una rueda gira con dificultad, el motor trabaja de más. Levantá la rueda y hacela girar con la mano. También puede ser una [cadena demasiado tensa](/guias/como-tensar-la-cadena-de-la-moto).',
            '**Falla del radiador**',
            'En las motos con refrigeración líquida: poco líquido, el ventilador que no prende, el termostato trabado o una manguera con pérdida.',
            ]],
            ['h2' => 'Cómo evitarlo en verano', 'id' => 'como-evitarlo-en-verano', 'body' => [
            ['list' => [
                'Revisá el aceite una vez por semana, con la moto derecha y según indica el manual.',
                'Usá el tipo de aceite que pide el manual, no el primero que te ofrezcan.',
                'Limpiá el barro de las aletas después de andar en tierra.',
                'Estacioná a la sombra cuando puedas.',
                'Si trabajás con la moto en las horas de más calor, hacé pausas cortas con el motor apagado.',
            ]],
            ]],
            ['h2' => 'Cuándo ir al taller', 'id' => 'cuando-ir-al-taller', 'body' => [
            'Llevala si recalienta con el aceite bien, si baja el nivel sin que veas pérdidas, si sale humo azul o blanco por el escape, o si escuchás golpes. Si el motor se trabó, aunque después haya vuelto a arrancar, no la sigas usando hasta que la revisen.',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['moto-no-arranca', 'cambio-de-aceite-de-la-moto', 'moto-gasta-mucha-nafta', 'cuanto-cuesta-mantener-una-moto'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'motos-baratas-en-paraguay' => [
        'group'           => 'precios',
        'title'           => 'Motos baratas en Paraguay: las 0 km de menor precio',
        'navLabel'        => 'Motos baratas en Paraguay: las 0 km de menor precio',
        'seoTitle'        => 'Motos baratas en Paraguay: las 0 km de menor precio',
        'metaDescription' => 'Motos baratas en Paraguay: los modelos 0 km con precio publicado de hasta ocho millones de guaraníes, con fuente, fecha y qué mirar antes de comprar.',
        'query'           => 'motos baratas en paraguay',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Motos baratas en Paraguay: las 0 km de menor precio', 'lead' => 'Las motos nuevas con el precio publicado más bajo que pudimos confirmar, y en qué fijarte para que lo barato no te salga caro.'],
        'intro'           => [
            'Si buscás una moto nueva y barata, el criterio de esta página es simple: modelos 0 km con un precio publicado de hasta ocho millones de guaraníes, ordenados del más bajo al más alto. Cada precio tiene su fuente y su fecha.',
        ],
        'sections'        => [
            ['h2' => 'Motos 0 km de menor precio', 'id' => 'motos-0-km-de-menor-precio', 'body' => [
            ['prices' => ['max' => 8000000]],
            'No es un ranking de calidad. Una moto figura primera sólo porque su precio publicado es el más bajo de los que pudimos confirmar.',
            ]],
            ['h2' => 'Qué tenés por ese precio', 'id' => 'que-tenes-por-ese-precio', 'body' => [
            'En este rango vas a encontrar sobre todo motos de calle y motonetas de 110 a 150 cc, con mecánica sencilla y refrigeración por aire. Lo que cambia entre una y otra es esto:',
            ['list' => [
                '**Frenos.** Muchas traen freno a tambor en las dos ruedas. Funciona y es simple de mantener, pero un disco adelante frena con menos esfuerzo, sobre todo si andás cargado.',
                '**Arranque.** Fijate si tiene arranque eléctrico y también pedal. El pedal te salva el día que la batería no da más.',
                '**Tanque.** Un tanque más grande significa menos paradas en la estación. Las motonetas suelen tener el tanque más chico.',
                '**Posición de manejo.** Una motoneta es más cómoda para subir y bajar seguido. Una moto de calle te da más estabilidad si salís a la ruta.',
            ]],
            ]],
            ['h2' => 'Cuándo lo barato sale caro', 'id' => 'cuando-lo-barato-sale-caro', 'body' => [
            ['list' => [
                '**No hay repuestos en tu zona.** Antes de comprar, llamá a dos casas de repuestos y preguntá por pastillas o cintas de freno, kit de transmisión y filtros de ese modelo.',
                '**El service de la garantía queda lejos.** Sumá los viajes a la cuenta.',
                '**El precio publicado no era el final.** Preguntá cuánto sale con inscripción, chapa y casco.',
                '**La cuota es baja, pero son muchas.** El total puede quedar bastante por encima del contado. Hacé la suma antes de firmar.',
            ]],
            ]],
            ['h2' => '¿Una nueva barata o una usada mejor?', 'id' => 'una-nueva-barata-o-una-usada-mejor', 'body' => [
            'Con la misma plata, una usada te puede dar más cilindrada o frenos a disco, pero sin garantía y con desgaste. Si no tenés quién la revise, una 0 km simple suele dar menos sorpresas. Si tenés un mecánico de confianza, una usada bien cuidada puede rendir más. Lo comparamos en [moto 0 km o usada](/guias/moto-0-km-o-usada), y si vas por la usada llevá el [checklist para revisarla](/guias/que-revisar-antes-de-comprar-una-moto-usada).',
            ]],
            ['h2' => 'Cómo elegir entre las más baratas', 'id' => 'como-elegir-entre-las-mas-baratas', 'body' => [
            ['ol' => [
                'Definí el uso: trabajo, estudio, delivery o paseo.',
                'Descartá las que no tengan repuestos ni taller cerca.',
                'Compará frenos, tanque y arranque en la ficha de cada modelo.',
                'Pedí el precio final por escrito y el plan en cuotas completo.',
                'Subite a la moto antes de decidir: tenés que llegar bien al piso y manejar cómodo.',
            ]],
            'Para ver todos los precios publicados, sin límite, mirá la [lista de precios de motos 0 km](/guias/precios-de-motos-0-km-en-paraguay).',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['precios-de-motos-0-km-en-paraguay', 'moto-0-km-o-usada', 'que-moto-conviene-para-trabajar', 'que-revisar-antes-de-comprar-una-moto-usada'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'motos-electricas-en-paraguay' => [
        'group'           => 'precios',
        'title'           => 'Motos eléctricas en Paraguay: precios y qué mirar',
        'navLabel'        => 'Motos eléctricas en Paraguay: precios y qué mirar',
        'seoTitle'        => 'Motos eléctricas en Paraguay: precios y qué mirar',
        'metaDescription' => 'Motos eléctricas en Paraguay: modelos con precio publicado, fuente y fecha, para qué uso convienen y qué preguntar sobre batería, carga y garantía.',
        'query'           => 'motos eléctricas paraguay',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Motos eléctricas en Paraguay: precios y qué mirar', 'lead' => 'Qué motos eléctricas tienen precio publicado en Paraguay, para qué uso convienen y qué preguntar sobre la batería antes de comprar.'],
        'intro'           => [
            'Una moto eléctrica no usa nafta ni aceite de motor, y es silenciosa. A cambio, dependés de la batería: cuánto dura cada carga, cuánto tarda en cargar y cuánto cuesta cambiarla. Acá tenés los modelos con precio publicado en Paraguay y las preguntas que conviene hacer.',
        ],
        'sections'        => [
            ['h2' => 'Precios de motos eléctricas', 'id' => 'precios-de-motos-electricas', 'body' => [
            ['prices' => ['cat' => 'electrica']],
            'Entre los modelos de la lista hay motonetas livianas para distancias cortas y motos más grandes. No son comparables sólo por precio: fijate en la velocidad y la autonomía que declara cada fabricante.',
            ]],
            ['h2' => 'Para quién conviene', 'id' => 'para-quien-conviene', 'body' => [
            ['list' => [
                '**Recorridos cortos y repetidos.** Ir al trabajo, a la facultad o hacer mandados en el barrio, volviendo a casa a cargar.',
                '**Quien tiene dónde enchufar.** Un garaje o patio con un toma en buen estado. Si vivís en un departamento, preguntá si la batería se saca para subirla.',
                '**Quien quiere menos mantenimiento.** No hay cambio de aceite, bujía ni filtro de aire. Siguen los frenos, las cubiertas y la suspensión.',
            ]],
            ]],
            ['h2' => 'Para quién no tanto', 'id' => 'para-quien-no-tanto', 'body' => [
            ['list' => [
                '**Viajes largos por ruta.** No podés cargar en unos minutos como en una estación de servicio.',
                '**Delivery de muchas horas.** Calculá si una carga alcanza para tu jornada. Si no, preguntá cuánto cuesta una segunda batería.',
                '**Zonas sin taller que la conozca.** Una falla eléctrica no la arregla cualquier mecánico.',
            ]],
            ]],
            ['h2' => 'Qué preguntar antes de comprar', 'id' => 'que-preguntar-antes-de-comprar', 'body' => [
            ['ol' => [
                '**¿Qué autonomía declara el fabricante y en qué condiciones?** Con acompañante, subidas o a fondo, rinde menos. Tomá el número como un máximo.',
                '**¿Qué batería tiene?** De plomo o de litio. La de litio es más liviana y suele durar más ciclos, pero cuesta más.',
                '**¿Cuánto tarda en cargar y con qué cargador?** Preguntá si el cargador viene incluido.',
                '**¿Cuánto cuesta una batería nueva y hay stock?** Es el gasto más grande que vas a tener. Pedí el precio por escrito.',
                '**¿Qué cubre la garantía?** Preguntá por separado por la batería, el motor y el controlador.',
                '**¿Necesita chapa y registro?** Preguntalo en el Registro de Automotores y en tu municipalidad con el modelo exacto, porque puede depender de la potencia y la velocidad.',
                '**¿Cuánto peso aguanta?** Importa si llevás acompañante o carga.',
            ]],
            ]],
            ['h2' => 'Cuánto gastás en carga', 'id' => 'cuanto-gastas-en-carga', 'body' => [
            'Para hacer tu propia cuenta necesitás dos datos: la capacidad de la batería en kilovatios hora, que figura en la ficha o en la batería, y el precio del kilovatio hora de tu factura de luz. Multiplicá uno por el otro y tenés el costo aproximado de una carga completa. Dividilo por los kilómetros que hacés con esa carga y comparalo con lo que gastás hoy en nafta por kilómetro.',
            'No te olvides de sumar la batería: dividí su precio por los meses que esperás que dure. Es el gasto que más gente deja afuera. Para el resto, usá la guía de [cuánto cuesta mantener una moto](/guias/cuanto-cuesta-mantener-una-moto).',
            ]],
            ['h2' => 'Cuidados en nuestro clima', 'id' => 'cuidados-en-nuestro-clima', 'body' => [
            ['list' => [
                'Dejá la moto a la sombra. El calor fuerte desgasta la batería.',
                'No la cargues apenas llegás de un viaje largo al sol: esperá a que se enfríe.',
                'No la guardes descargada por semanas. Dejala con carga media y revisala cada tanto.',
                'Evitá las calles inundadas y no la laves con agua a presión sobre las conexiones.',
            ]],
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['precios-de-motos-0-km-en-paraguay', 'cuanto-cuesta-mantener-una-moto', 'que-moto-conviene-para-trabajar', 'seguro-contra-terceros-para-motos'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'precio-de-cuatriciclos-en-paraguay' => [
        'group'           => 'precios',
        'title'           => 'Cuatriciclos en Paraguay: precios y cómo elegir',
        'navLabel'        => 'Cuatriciclos en Paraguay: precios y cómo elegir',
        'seoTitle'        => 'Cuatriciclos en Paraguay: precios y cómo elegir',
        'metaDescription' => 'Cuatriciclos en Paraguay: precios publicados con fuente y fecha, diferencias entre los de paseo, los de trabajo y los 4x4, y qué revisar al comprar.',
        'query'           => 'cuatriciclos paraguay precios',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Cuatriciclos en Paraguay: precios y cómo elegir', 'lead' => 'Los cuatriciclos 0 km con precio publicado en Paraguay, qué diferencia a uno de paseo de uno de trabajo y qué cuidar al usarlo.'],
        'intro'           => [
            'Un cuatriciclo sirve para el campo, la estancia, la playa del río o el paseo de fin de semana. El precio cambia mucho según para qué está hecho: uno chico de paseo cuesta una fracción de lo que vale un 4x4 de trabajo.',
        ],
        'sections'        => [
            ['h2' => 'Precios de cuatriciclos 0 km', 'id' => 'precios-de-cuatriciclos-0-km', 'body' => [
            ['prices' => ['cat' => 'cuatriciclo']],
            ]],
            ['h2' => 'Qué tipo de cuatriciclo te sirve', 'id' => 'que-tipo-de-cuatriciclo-te-sirve', 'body' => [
            '**De paseo y para empezar**',
            'Son los de menor cilindrada y los más baratos de la lista. Livianos y simples, pensados para terreno fácil y distancias cortas. Fijate en la edad y el peso recomendados por el fabricante si lo va a usar un adolescente, y no lo dejes manejar solo.',
            '**Deportivos o todo terreno**',
            'Tienen más motor y suspensión más larga. Son divertidos en arena o tierra, pero cansan más y no están hechos para cargar.',
            '**De trabajo y 4x4**',
            'Los usás para recorrer el campo, llevar herramientas o tirar de un remolque chico. Traen parrillas adelante y atrás, y la tracción en las cuatro ruedas ayuda en el barro. Son más pesados, más caros y gastan más.',
            ]],
            ['h2' => 'Qué mirar antes de comprar', 'id' => 'que-mirar-antes-de-comprar', 'body' => [
            ['ol' => [
                '**Tracción.** Si el terreno es arena seca o camino firme, un 4x2 puede alcanzar. Para barro y subidas, preguntá por el 4x4 y cómo se conecta.',
                '**Transmisión.** La automática es más fácil para principiantes. Preguntá si tiene marcha atrás.',
                '**Capacidad de carga y remolque.** Pedí el dato del manual, no una estimación del vendedor.',
                '**Refrigeración.** En trabajos lentos y con calor, una buena refrigeración importa más que la potencia.',
                '**Repuestos y cubiertas.** Las cubiertas de cuatriciclo son caras y no se consiguen en cualquier gomería. Preguntá el precio antes.',
                '**Papeles.** Consultá en el Registro de Automotores y en tu municipalidad si el modelo se puede inscribir y por dónde puede circular. Algunos son sólo para uso fuera de la calle.',
            ]],
            ]],
            ['h2' => 'Seguridad: no es una moto con cuatro ruedas', 'id' => 'seguridad-no-es-una-moto-con-cuatro-ruedas', 'body' => [
            'Un cuatriciclo parece estable, pero puede volcar en una curva cerrada o en una subida, y pesa lo suficiente para lastimarte. Casco siempre, también en el campo. Botas y pantalón largo. No lleves acompañante si el modelo es para una sola persona, y no lo uses en el asfalto a velocidad: las cubiertas de tierra agarran poco.',
            ]],
            ['h2' => 'Dónde guardarlo y cómo cuidarlo', 'id' => 'donde-guardarlo-y-como-cuidarlo', 'body' => [
            'Lavalo después de cada salida con barro, sin apuntar agua a presión a los rulemanes ni al filtro de aire. Secá los frenos dando una vuelta corta y engrasá los puntos que marca el manual.',
            ]],
            ['h2' => 'Si comprás uno usado', 'id' => 'si-compras-uno-usado', 'body' => [
            ['list' => [
                'Levantá cada rueda y movela con la mano: no tiene que tener juego.',
                'Mirá el chasis por debajo. Buscá soldaduras, golpes y óxido.',
                'Probá la marcha atrás y, si tiene, la tracción 4x4.',
                'Revisá si hay agua o barro en el filtro de aire. Es señal de que cruzó agua profunda.',
                'Pedí la factura de compra y los números de chasis y motor. Las señales de alerta son las mismas que en una moto: leé [cómo comprar sin que te estafen](/guias/como-comprar-una-moto-usada-sin-que-te-estafen).',
            ]],
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['precios-de-motos-0-km-en-paraguay', 'precio-de-motocarros-en-paraguay', 'comprar-moto-en-cuotas-en-paraguay', 'cuanto-cuesta-mantener-una-moto'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'precio-de-motocarros-en-paraguay' => [
        'group'           => 'precios',
        'title'           => 'Motocarros en Paraguay: precios y para qué sirven',
        'navLabel'        => 'Motocarros en Paraguay: precios y para qué sirven',
        'seoTitle'        => 'Motocarros en Paraguay: precios y para qué sirven',
        'metaDescription' => 'Motocarros en Paraguay: precios publicados de motocargas 0 km con fuente y fecha, cuándo convienen y qué preguntar sobre carga, papeles y repuestos.',
        'query'           => 'motocarro precio paraguay',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Motocarros en Paraguay: precios y para qué sirven', 'lead' => 'Los motocarros de carga 0 km con precio publicado en Paraguay, cuándo conviene uno y qué preguntar antes de ponerlo a trabajar.'],
        'intro'           => [
            'El motocarro, motocarga o triciclo de carga es una moto con una caja atrás sobre dos ruedas. Lo usan almacenes, distribuidores de gas y agua, recicladores, vendedores ambulantes y pequeños fletes. Lleva mucho más que una moto y cuesta bastante menos que una camioneta.',
        ],
        'sections'        => [
            ['h2' => 'Precios de motocarros 0 km', 'id' => 'precios-de-motocarros-0-km', 'body' => [
            ['prices' => ['cat' => 'motocarro-carga']],
            ]],
            ['h2' => 'Cuándo conviene un motocarro', 'id' => 'cuando-conviene-un-motocarro', 'body' => [
            ['list' => [
                '**Repartís bultos todos los días en la misma zona.** Garrafas, bidones, bebidas, materiales livianos o muebles chicos.',
                '**Los recorridos son cortos y a baja velocidad.** Cargado, no es un vehículo para la ruta.',
                '**Una moto te queda chica, pero una camioneta no se paga sola.** Hacé la cuenta con los viajes que hoy pagás a un tercero.',
            ]],
            'No conviene si tenés que hacer muchos kilómetros por ruta, si la carga se arruina con la lluvia y no vas a ponerle techo, o si tus calles tienen subidas muy fuertes.',
            ]],
            ['h2' => 'Qué preguntar antes de comprar', 'id' => 'que-preguntar-antes-de-comprar', 'body' => [
            ['ol' => [
                '**¿Cuántos kilos carga, según el manual?** Pedí el dato escrito. Cargar de más rompe el diferencial, dobla la caja y alarga la frenada.',
                '**¿Qué medidas tiene la caja?** Medí lo que vas a llevar antes de ir.',
                '**¿La caja es volcable?** Ahorra tiempo con arena, escombros o reciclado.',
                '**¿Tiene marcha atrás y reducida?** La reducida ayuda a salir cargado y a subir.',
                '**¿Cómo frena?** Con carga necesitás bastante más distancia. Probalo con peso, no vacío.',
                '**¿Qué registro y qué papeles necesito?** Preguntalo en tu municipalidad y en el Registro de Automotores con el modelo exacto. Consultá también si necesitás habilitación para trabajar.',
                '**¿Hay repuestos?** Preguntá por cubiertas, embrague, cardán o cadena, y rulemanes de las ruedas traseras.',
            ]],
            ]],
            ['h2' => 'Cuánto cuesta tenerlo', 'id' => 'cuanto-cuesta-tenerlo', 'body' => [
            'El motor trabaja mucho más exigido que el de una moto común, así que gasta más nafta y pide aceite más seguido. Las cubiertas traseras y los frenos se terminan antes. Llevá un cuaderno con los kilómetros, los litros y los arreglos: en dos meses sabés cuánto te cuesta cada viaje. La forma de hacer la cuenta está en [cuánto cuesta mantener una moto](/guias/cuanto-cuesta-mantener-una-moto).',
            ]],
            ['h2' => 'Cómo manejarlo cargado', 'id' => 'como-manejarlo-cargado', 'body' => [
            ['list' => [
                'Poné lo más pesado abajo y cerca del centro de la caja, nunca atrás de todo.',
                'Atá la carga. Un bulto que se mueve en una curva te puede volcar.',
                'Doblá despacio: con tres ruedas no te podés inclinar como en una moto.',
                'Dejá el doble de distancia con el vehículo de adelante.',
                'Revisá la presión de las tres cubiertas antes de salir.',
                'Casco siempre, y luces funcionando también de día.',
            ]],
            ]],
            ['h2' => 'Techo y caja: lo que se agrega después', 'id' => 'techo-y-caja-lo-que-se-agrega-despues', 'body' => [
            'Mucha gente le pone techo, barandas o una caja cerrada. Todo eso pesa y se descuenta de la carga máxima. Preguntá también si cambiar la caja afecta la garantía.',
            ]],
            ['h2' => 'Si lo comprás para trabajar y en cuotas', 'id' => 'si-lo-compras-para-trabajar-y-en-cuotas', 'body' => [
            'Compará la cuota con lo que el motocarro te deja en un mes flojo, no en el mejor mes. Dejá margen para un arreglo, porque si se para no cobrás. Antes de firmar, leé [cómo comprar una moto en cuotas](/guias/comprar-moto-en-cuotas-en-paraguay).',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['que-moto-conviene-para-trabajar', 'precios-de-motos-0-km-en-paraguay', 'cuanto-cuesta-mantener-una-moto', 'comprar-moto-en-cuotas-en-paraguay'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'precios-de-motos-0-km-en-paraguay' => [
        'group'           => 'precios',
        'title'           => 'Precios de motos 0 km en Paraguay',
        'navLabel'        => 'Precios de motos 0 km en Paraguay',
        'seoTitle'        => 'Precios de motos 0 km en Paraguay',
        'metaDescription' => 'Precios de motos 0 km en Paraguay, de menor a mayor: Kenton, Yamaha, Honda, TVS y más, con la fuente de cada precio y la fecha de consulta.',
        'query'           => 'precios de motos en paraguay',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Precios de motos 0 km en Paraguay', 'lead' => 'Los precios de motos nuevas que publican los distribuidores y comercios, ordenados de menor a mayor, con la fuente y la fecha en que los consultamos.'],
        'intro'           => [
            'Acá tenés los precios de motos 0 km que publican en su sitio los distribuidores y comercios de Paraguay. No son estimaciones: cada fila dice quién lo publica y cuándo lo consultamos. Si un modelo no figura, es porque no encontramos un precio publicado que pudiéramos confirmar.',
        ],
        'sections'        => [
            ['h2' => 'Lista de precios de motos nuevas', 'id' => 'lista-de-precios-de-motos-nuevas', 'body' => [
            ['prices' => []],
            ]],
            ['h2' => 'Cómo leer estos precios', 'id' => 'como-leer-estos-precios', 'body' => [
            ['list' => [
                '**Son precios de lista publicados.** El comercio puede tener una promoción, otro precio al contado o un recargo. Confirmalo antes de ir.',
                '**Miralos junto con la fecha.** Un precio consultado hace varios meses puede haber cambiado. Cuando pasa demasiado tiempo sin volver a confirmarlo, lo sacamos de la lista.',
                '**Preguntá qué incluye.** El precio de la moto puede no incluir la inscripción, la chapa, el casco o el flete. Pedí el total con los papeles hechos.',
                '**El precio en cuotas es otro.** Sumá la entrega y todas las cuotas, y compará ese total con el contado. Te explicamos la cuenta en [cómo comprar una moto en cuotas](/guias/comprar-moto-en-cuotas-en-paraguay).',
            ]],
            ]],
            ['h2' => 'Qué cambia el precio de una moto', 'id' => 'que-cambia-el-precio-de-una-moto', 'body' => [
            '**La cilindrada y el motor**',
            'Dentro de una misma marca, pasar de 110 o 125 a 150 y después a 200 cc suele encarecer la moto, pero no siempre mucho: hay modelos de 150 cc que cuestan casi lo mismo que uno de 125. Por eso conviene comparar modelo por modelo y no sólo por cilindrada. Si dudás, leé [125, 150 o 200 cc: cuál te sirve](/guias/125-150-o-200-cc-cual-elegir).',
            '**Los frenos y el equipamiento**',
            'El freno a disco, las llantas de aleación, el arranque eléctrico o el tablero digital suben el precio. Dos versiones del mismo modelo pueden diferir sólo en eso. Fijate en la ficha de cada una si la diferencia te sirve.',
            '**El tipo de moto**',
            'Una moto de calle simple cuesta menos que una enduro, una scooter automática o un cuatriciclo de la misma marca. En las motos de alta cilindrada, algunos distribuidores publican directamente en dólares; esas las mostramos en la página de cada modelo.',
            ]],
            ['h2' => 'Antes de decidir', 'id' => 'antes-de-decidir', 'body' => [
            ['ol' => [
                'Elegí dos o tres modelos de la lista y abrí la ficha de cada uno.',
                'Pedí el precio final por escrito en al menos dos comercios, con papeles incluidos.',
                'Preguntá qué cubre la garantía y qué services exige.',
                'Preguntá en un taller de tu zona si consigue repuestos para ese modelo.',
                'Calculá el gasto mensual con [cuánto cuesta mantener una moto](/guias/cuanto-cuesta-mantener-una-moto).',
            ]],
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['motos-baratas-en-paraguay', 'moto-0-km-o-usada', 'comprar-moto-en-cuotas-en-paraguay', 'cuanto-cuesta-mantener-una-moto'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'cambio-de-aceite-de-la-moto' => [
        'group'           => 'reparacion',
        'title'           => 'Cambio de aceite de la moto: cuándo y cómo hacerlo',
        'navLabel'        => 'Cambio de aceite de la moto: cuándo y cómo hacerlo',
        'seoTitle'        => 'Cambio de aceite de la moto: cuándo y cómo hacerlo',
        'metaDescription' => 'Cambio de aceite de la moto: cada cuánto hacerlo, qué aceite usar, cómo cambiarlo paso a paso en casa y los errores que arruinan el motor.',
        'query'           => 'cada cuánto cambiar el aceite de la moto',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Cambio de aceite de la moto: cuándo y cómo hacerlo', 'lead' => 'Cómo saber cuándo cambiar el aceite, qué aceite comprar, cómo hacerlo en casa y qué errores terminan arruinando el motor.'],
        'intro'           => [
            'El cambio de aceite es el mantenimiento más barato y el que más alarga la vida del motor. En la mayoría de las motos chicas, el mismo aceite cuida el motor, el embrague y la caja, así que cuando se degrada sufre todo junto.',
        ],
        'sections'        => [
            ['h2' => 'Cada cuánto cambiar el aceite', 'id' => 'cada-cuanto-cambiar-el-aceite', 'body' => [
            'La respuesta correcta está en el manual de tu moto, y cambia según el modelo. El manual da un límite en kilómetros y otro en meses: vale el que se cumpla primero. Si no tenés el manual, pedile el dato a un taller que trabaje con esa marca.',
            'Acortá ese plazo si usás la moto en condiciones duras:',
            ['list' => [
                'Delivery o muchas horas por día en el tránsito.',
                'Caminos de tierra y polvo.',
                'Viajes muy cortos, en los que el motor no llega a calentarse bien.',
                'Carga o acompañante casi siempre.',
            ]],
            'Si la moto es nueva, el primer cambio se hace mucho antes que los siguientes. No te lo saltees: suele ser condición de la garantía.',
            ]],
            ['h2' => 'Cómo saber si ya está vencido', 'id' => 'como-saber-si-ya-esta-vencido', 'body' => [
            ['list' => [
                'Está muy negro y se siente líquido como agua entre los dedos.',
                'Los cambios entran duros o cuesta encontrar el punto muerto.',
                'El motor suena más áspero o calienta más de lo normal.',
                'El nivel está por debajo del mínimo.',
            ]],
            'El color solo no alcanza: el aceite se oscurece rápido aunque todavía sirva. Guiate por los kilómetros.',
            ]],
            ['h2' => 'Qué aceite comprar', 'id' => 'que-aceite-comprar', 'body' => [
            'Buscá tres datos en el manual y pedí exactamente eso:',
            ['ol' => [
                '**La viscosidad.** Son los números con una W en el medio que figuran en el envase.',
                '**La norma para embrague en baño de aceite.** Las motos con embrague manual necesitan un aceite que diga JASO MA o MA2.',
                '**La cantidad.** Poner de más es tan malo como poner de menos.',
            ]],
            'No uses aceite de auto en una moto con embrague manual: algunos traen aditivos que lo hacen patinar. En las scooters automáticas la norma puede ser otra, así que mirá el manual.',
            ]],
            ['h2' => 'Cómo cambiarlo paso a paso', 'id' => 'como-cambiarlo-paso-a-paso', 'body' => [
            'Necesitás la llave para el tapón, un recipiente, un embudo, trapos y el aceite nuevo. Si tu moto tiene filtro de aceite, comprá uno.',
            ['ol' => [
                'Prendé el motor unos minutos para que el aceite se afloje. Tibio, no hirviendo.',
                'Apagalo y poné la moto derecha, sobre el caballete central si tiene.',
                'Poné el recipiente abajo y sacá el tapón de drenaje. Cuidado, que quema.',
                'Dejá que caiga todo. Tarda varios minutos.',
                'Mirá el aceite viejo. Si ves virutas de metal que se notan a simple vista, consultá con un mecánico.',
                'Limpiá el tapón, revisá la arandela y cambiala si está aplastada.',
                'Cambiá o limpiá el filtro, si corresponde.',
                'Poné el tapón con la mano y después ajustá firme, sin pasarte: la rosca del motor es blanda.',
                'Cargá la cantidad que dice el manual con el embudo.',
                'Prendé el motor un minuto, apagalo, esperá y medí el nivel.',
            ]],
            'Anotá la fecha y el kilometraje. Un papel debajo del asiento alcanza.',
            ]],
            ['h2' => 'Errores comunes', 'id' => 'errores-comunes', 'body' => [
            ['list' => [
                '**Completar siempre y no cambiar nunca.** El aceite nuevo se mezcla con el sucio.',
                '**Medir con la moto inclinada.** Da un nivel falso.',
                '**Pasarse de aceite.** Puede salir por el respiradero y ensuciar el filtro de aire.',
                '**Ajustar el tapón con demasiada fuerza.** Si barrés la rosca, el arreglo sale mucho más caro que el aceite.',
                '**Tirar el aceite usado al desagüe o a la tierra.** Contamina el agua. Guardalo en un bidón y preguntá en un taller si lo reciben.',
            ]],
            ]],
            ['h2' => '¿Hacerlo en casa o en el taller?', 'id' => 'hacerlo-en-casa-o-en-el-taller', 'body' => [
            'Si tenés las herramientas, no es difícil. En el taller aprovechás para que miren frenos, [cadena](/guias/como-tensar-la-cadena-de-la-moto) y luces. Pedí ver el envase del aceite que van a usar y guardá el comprobante: te sirve para la garantía y para cuando vendas la moto.',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['moto-recalienta', 'cuanto-cuesta-mantener-una-moto', 'como-tensar-la-cadena-de-la-moto', 'moto-no-arranca'],
        'quiz'            => null,
        'sources'         => [],
    ],
    'como-tensar-la-cadena-de-la-moto' => [
        'group'           => 'reparacion',
        'title'           => 'Cómo tensar la cadena de la moto y cuidarla',
        'navLabel'        => 'Cómo tensar la cadena de la moto y cuidarla',
        'seoTitle'        => 'Cómo tensar la cadena de la moto y cuidarla',
        'metaDescription' => 'Cómo tensar la cadena de la moto paso a paso: medir el juego, alinear la rueda, lubricarla con polvo y lluvia, y saber cuándo cambiar el kit de arrastre.',
        'query'           => 'cómo tensar la cadena de la moto',
        'published'       => '2026-12-23',
        'updated'         => '2026-12-23',
        'hero'            => ['h1' => 'Cómo tensar la cadena de la moto y cuidarla', 'lead' => 'Cómo medir si la cadena está floja, cómo tensarla sin desalinear la rueda, cada cuánto lubricarla y cuándo hay que cambiar el kit completo.'],
        'intro'           => [
            'Una cadena floja golpea, salta y se puede salir. Una demasiado tensa rompe rulemanes y le roba fuerza al motor. Ajustarla lleva quince minutos y hace durar mucho más el kit de arrastre, que es la cadena, el piñón y la corona.',
        ],
        'sections'        => [
            ['h2' => 'Cómo saber si está floja', 'id' => 'como-saber-si-esta-floja', 'body' => [
            ['ol' => [
                'Apagá la moto, ponela en punto muerto y sobre el caballete.',
                'Buscá la mitad de la parte de abajo de la cadena, entre el piñón y la corona.',
                'Movela con el dedo hacia arriba y hacia abajo, y medí cuánto se mueve con una regla.',
                'Compará con lo que pide el manual. Muchas motos traen el dato en una calcomanía cerca de la rueda trasera.',
                'Girá la rueda y repetí en varios puntos. La cadena no se gasta pareja: ajustá según el punto más tenso.',
            ]],
            'Fijate también si el manual pide medir con la moto en el caballete o apoyada con peso, porque el resultado cambia.',
            ]],
            ['h2' => 'Cómo tensarla paso a paso', 'id' => 'como-tensarla-paso-a-paso', 'body' => [
            'Necesitás la llave de la tuerca del eje trasero y otra para los tensores.',
            ['ol' => [
                'Aflojá la tuerca del eje trasero. Si tiene chaveta, sacala primero.',
                'Aflojá las contratuercas de los tensores, una de cada lado.',
                'Girá los dos tensores **la misma cantidad**, de a cuarto de vuelta.',
                'Mirá las marcas de los dos lados del basculante. Tienen que coincidir. Si no, la rueda queda torcida y se come la cubierta y la corona.',
                'Medí el juego otra vez.',
                'Ajustá la tuerca del eje con firmeza. El valor exacto está en el manual. Poné la chaveta.',
                'Ajustá las contratuercas, girá la rueda y revisá que el freno trasero funcione y no roce.',
            ]],
            'Si no estás seguro de haber ajustado bien el eje, pasá por un taller antes de salir a la ruta. De esa tuerca depende la rueda.',
            ]],
            ['h2' => 'Limpieza y lubricación', 'id' => 'limpieza-y-lubricacion', 'body' => [
            'Con nuestro polvo rojo y la lluvia, la cadena pide atención seguido. Lubricala después de cada lluvia fuerte y apenas la veas seca.',
            ['list' => [
                'Limpiala con un cepillo y un producto para cadenas o querosén. No uses nafta: reseca los retenes y es peligrosa.',
                'Secala con un trapo.',
                'Poné lubricante para cadenas del lado de adentro, girando la rueda con la mano. **Nunca con el motor en marcha:** te puede agarrar los dedos.',
                'Dejá que penetre unos minutos y sacá lo que sobra. El exceso junta tierra.',
            ]],
            'El aceite usado del motor no es buen lubricante: está sucio y salpica la cubierta.',
            ]],
            ['h2' => 'Cuándo cambiar el kit de arrastre', 'id' => 'cuando-cambiar-el-kit-de-arrastre', 'body' => [
            ['list' => [
                'Los dientes de la corona están afilados o doblados como un gancho.',
                'Tirás de la cadena hacia atrás, en la corona, y se separa del diente.',
                'Ya no queda recorrido en los tensores.',
                'Hay eslabones trabados que no doblan.',
                'Tenés que tensarla cada pocos días.',
            ]],
            'Cambiá las tres piezas juntas. Una cadena nueva sobre una corona gastada se arruina enseguida. Pedí el kit con la marca, el modelo y el año de tu moto, o llevá las piezas viejas para comparar los dientes.',
            ]],
            ['h2' => 'Cada cuánto revisarla', 'id' => 'cada-cuanto-revisarla', 'body' => [
            'Mirala una vez por semana si trabajás con la moto, y siempre antes de un viaje largo. Una cadena nueva se estira más en los primeros días, así que controlala antes de lo habitual después de cambiar el kit.',
            ]],
            ['h2' => 'Si la moto no tiene cadena', 'id' => 'si-la-moto-no-tiene-cadena', 'body' => [
            'Las scooters automáticas usan una correa y un variador, que no se tensan en casa. Se cambian cuando lo indica el manual. Si tu scooter patina, vibra al salir o perdió velocidad, llevala a revisar.',
            ]],
        ],
        'faq'             => [],
        'links'           => [],
        'related'         => ['cambio-de-aceite-de-la-moto', 'cuanto-cuesta-mantener-una-moto', 'moto-gasta-mucha-nafta', 'que-revisar-antes-de-comprar-una-moto-usada'],
        'quiz'            => null,
        'sources'         => [],
    ],
];
