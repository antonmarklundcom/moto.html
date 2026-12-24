<?php
/**
 * Model pages, /motos/{marca}/{modelo} — the editorial half, and the site's
 * traffic engine (PLAN §2.1, D18: price, specs, consumption, maintenance,
 * parts, "used" checklist, versions and FAQ on ONE URL, in sections with ids).
 * Specs and prices render from content/catalogo.php and are never retyped
 * here. Written by B1a/B1b, each inside its own /* == B1x == *\/ block.
 *
 * Key: "marca/modelo", exactly as in content/catalogo.php 'modelos'.
 *
 *   title         ?string  <title> override; default "{Marca} {Modelo}: precio en
 *                           Paraguay y ficha técnica" (no price in titles: it expires)
 *   description   ?string  120–160 chars, unique; default built from the record
 *   intro         blocks   under the H1
 *   paraQuien     blocks   #para-quien — who the model suits and who it does not
 *   mantenimiento blocks   #mantenimiento — intervals only with a manual as source
 *                          (['fact' => hecho]); otherwise general advice, no numbers
 *   repuestos     blocks   #repuestos
 *   revisarUsada  blocks   #usada — what to check on a used unit
 *   faq           array    [['q','a'], …]
 *   updated       string   YYYY-MM-DD
 *
 * Gate: >= 300 rendered words AND (>= 3 specs with a source OR a price
 * consulted <= 120 days ago). The spec table does count as words; the TOC
 * does not.
 */

declare(strict_types=1);

return [
    'honda/navi-110' => [
        'intro'   => [
            'La Navi es la automática más simple de Honda: no tiene embrague ni cambios, acelerás y andás. Mezcla la comodidad de una scooter con el aspecto de una moto chica, y por eso la eligen mucho para aprender y para moverse en la ciudad.',
            'Los dos frenos son a tambor, suficientes para velocidades urbanas pero sin la respuesta de un disco. Las ruedas son chicas, así que en empedrado y baches se siente más que en una moto de calle. Si vas a salir seguido a la ruta, te conviene mirar algo con más motor.',
        ],
        'paraQuien' => [
            '**Te sirve si** estás aprendiendo, hacés trayectos cortos y querés olvidarte del embrague. También si compartís la moto con alguien que nunca manejó una con cambios.',
            '**No tanto si** llevás acompañante todos los días o tu camino es puro empedrado: las ruedas chicas y el motor de 110 cc lo hacen sentir.',
        ],
        'updated' => '2026-12-23',
    ],
    'honda/xr-250-tornado' => [
        'intro'   => [
            'La Tornado es una doble propósito para quien de verdad sale del asfalto. Tiene caja de seis marchas, refrigeración por aire y más potencia y torque que las enduro de 150 y 200 cc que se venden acá.',
            'Esa diferencia se paga: es una de las motos más caras de esta lista. Tiene sentido si hacés ruta y tierra en el mismo viaje, o si llevás equipaje. Para uso urbano, una 150 hace lo mismo con menos gasto. Si la buscás usada, revisá bien los números de chasis y motor antes de pagar.',
        ],
        'paraQuien' => [
            '**Te sirve si** hacés viajes largos con tramos de tierra y ya tenés experiencia con motos altas.',
            '**No tanto si** la querés sólo para ir al trabajo por asfalto. Para eso pagás de más y manejás una moto más grande de lo que necesitás.',
        ],
        'updated' => '2026-12-23',
    ],
    'star/smx-150' => [
        'intro'   => [
            'La SMX 150 es la enduro de la línea Star: rueda delantera grande, freno a disco adelante y tambor atrás, y arranque eléctrico con pedal de respaldo. Es una combinación práctica para quien vive sobre calle de tierra o empedrado y usa la moto todos los días.',
            'La rueda delantera alta ayuda a pasar pozos, pero también sube el asiento: probá si llegás bien al piso. No encontramos un precio publicado que pudiéramos confirmar, así que pedilo directamente en un comercio de la marca.',
        ],
        'paraQuien' => [
            '**Te sirve si** tu calle no tiene asfalto y necesitás una moto alta, con ruedas de enduro y freno a disco adelante, para usar todos los días.',
            '**No tanto si** medís poco o usás la moto sólo en el centro: una de calle es más baja, más liviana de mover y más barata de calzar.',
        ],
        'updated' => '2026-12-23',
    ],
    'star/dax-110' => [
        'intro'   => [
            'La Dax 110 es una motoneta de las simples: motor chico, frenos a tambor en las dos ruedas y arranque eléctrico y a pedal. Está pensada para trayectos cortos, mandados y barrio.',
            'Lo bueno de un equipamiento así es que hay poco para romperse y cualquier taller la entiende. Lo que resignás es potencia para subir cargado y frenada en velocidad. No encontramos un precio publicado que pudiéramos confirmar. Antes de comprarla, preguntá qué garantía trae y dónde se hacen los services.',
        ],
        'paraQuien' => [
            '**Te sirve si** la usás en el barrio, para ir a estudiar o hacer mandados, y querés subir y bajar fácil. El arranque a pedal ayuda cuando la moto queda parada varios días y la batería pierde carga.',
            '**No tanto si** hacés reparto todo el día, llevás acompañante o salís a la ruta. Con frenos a tambor y un motor chico, vas a pedirle más de lo que da. En ese caso mirá una de 125 o 150 cc de calle.',
        ],
        'updated' => '2026-12-23',
    ],
    'yamaha/xtz-150' => [
        'intro'   => [
            'La XTZ 150 es la doble propósito mediana de Yamaha. Tiene un asiento alto y un tanque de buen tamaño para una moto de su cilindrada, lo que la hace cómoda en caminos de tierra y viajes entre ciudades.',
            'Cuesta bastante más que las enduro de 150 cc de Kenton, y esa es la decisión principal: pagás la marca. Compará también el peso, porque se nota en el barro y al estacionar. Si medís menos que el promedio, sentate en la moto antes de decidir.',
        ],
        'updated' => '2026-12-23',
    ],
    'yamaha/ybr-125z' => [
        'intro'   => [
            'La YBR 125Z es una moto de calle para usar todos los días: arranque eléctrico, refrigeración por aire y un tanque grande para su cilindrada, así que parás menos a cargar.',
            'Es una moto conocida en los talleres, algo que pesa cuando la usás para trabajar. El precio publicado está por encima de las 125 y 150 de otras marcas que se venden en el país, así que antes de elegirla compará el equipamiento y preguntá en tu zona cuánto cuestan los repuestos originales y los alternativos.',
        ],
        'paraQuien' => [
            '**Te sirve si** hacés muchos kilómetros por día y valorás no parar seguido a cargar nafta. También si querés arranque eléctrico y una mecánica simple, refrigerada por aire.',
            '**No tanto si** tu prioridad es pagar lo menos posible por cada centímetro cúbico: ahí ganan las 150 de marcas más económicas.',
        ],
        'updated' => '2026-12-23',
    ],
    'yamaha/yc-z-110' => [
        'intro'   => [
            'La YC-Z 110 es la entrada a Yamaha entre las motos de calle. Motor chico con carburador, refrigerado por aire, para ciudad y distancias cortas.',
            'El tanque es más chico que el de una 125 o 150, así que si hacés muchos kilómetros por día vas a pasar seguido por la estación. A cambio, es liviana en el tránsito y simple de mantener. Por el mismo precio hay motos de 150 cc de otras marcas: la pregunta es si preferís más motor o la red de Yamaha.',
        ],
        'paraQuien' => [
            '**Te sirve si** querés una moto de calle chica, con cambios y embrague, para moverte solo por la ciudad.',
            '**No tanto si** hacés más ruta que ciudad o cargás peso. En esos casos, la YBR 125Z de la misma marca tiene más motor y un tanque bastante más grande.',
        ],
        'updated' => '2026-12-23',
    ],
    'suzuki/gixxer-150' => [
        'intro'   => [
            'La Gixxer 150 es una naked de calle con caja de cinco marchas y arranque eléctrico y a pedal, algo poco común en su segmento y muy útil el día que falla la batería.',
            'Apunta a quien quiere una moto con más presencia que una utilitaria, pero todavía fácil de usar en la ciudad. No pudimos confirmar el precio en la página del modelo, así que pedilo al distribuidor. Compará también la versión de 250 cc si pensás hacer ruta con acompañante.',
        ],
        'paraQuien' => [
            '**Te sirve si** buscás una naked de ciudad con buen aspecto y no te hace falta llevar carga.',
            '**No tanto si** la necesitás para reparto con caja: hay motos utilitarias más baratas y con portaequipaje más firme. Para esas, mirá qué moto conviene para trabajar.',
        ],
        'updated' => '2026-12-23',
    ],
    'suzuki/gixxer-250' => [
        'intro'   => [
            'La Gixxer 250 suma una marcha y mucho más motor que la 150, y cambia la refrigeración por aire por una de aceite, que soporta mejor el uso exigido.',
            'Es una moto de calle para quien ya tiene experiencia y combina ciudad con ruta. El tanque es del mismo tamaño que el de la 150, así que la autonomía depende de cuánto le exijas. No pudimos confirmar el precio en la página del modelo: pedilo al distribuidor con los papeles incluidos.',
        ],
        'paraQuien' => [
            '**Te sirve si** hacés ruta todas las semanas y querés ir a la velocidad del tránsito sin llevar el motor al límite, o si llevás acompañante seguido.',
            '**No tanto si** es tu primera moto o la usás sólo en el centro. La 150 pesa menos en el bolsillo, gasta menos y en la ciudad llega igual de rápido.',
        ],
        'updated' => '2026-12-23',
    ],
    'suzuki/v-strom-250' => [
        'intro'   => [
            'La V-Strom 250 es una moto para viajar con la cilindrada justa: posición erguida y más peso que una enduro de 150 o 200 cc, que en la ruta se traduce en estabilidad.',
            'Suzuki publica el precio en dólares, así que lo que pagás en guaraníes depende de la cotización del día. No es una moto para barro: es para asfalto y ripio en buen estado. Si vas a poner valijas, preguntá por los soportes y por la carga máxima del manual.',
        ],
        'paraQuien' => [
            '**Te sirve si** tu plan es viajar por asfalto los fines de semana y usarla en la ciudad los otros días. La posición erguida cansa menos en trayectos largos.',
            '**No tanto si** tu camino diario tiene barro profundo o arena. Para eso convienen las enduro, que son más livianas y tienen ruedas más finas y altas. Tampoco si vas a hacer sólo trayectos cortos: una moto más liviana es más práctica para estacionar.',
            '**Compará con** la Gixxer 250, que tiene la misma cilindrada, pero está hecha para calle y no para llevar equipaje.',
        ],
        'updated' => '2026-12-23',
    ],
    'suzuki/dr-650' => [
        'intro'   => [
            'La DR 650 es de otra categoría: un motor grande, refrigerado por aire y aceite, en una moto pensada para tierra y viajes largos. Tiene arranque eléctrico y caja de cinco marchas.',
            'Es sencilla para su tamaño, y por eso tiene seguidores entre quienes viajan lejos de los talleres. No es para aprender: es alta, pesada comparada con una 200 y con mucha fuerza desde abajo. El precio que publica la marca cambió desde nuestra consulta anterior, así que pedilo actualizado al distribuidor.',
        ],
        'paraQuien' => [
            '**Te sirve si** ya tuviste una enduro de menor cilindrada y viajás lejos, por caminos donde no hay asfalto ni talleres. Un motor grande y simple perdona mucho en esas condiciones.',
            '**No tanto si** es tu primera moto, si medís poco o si la usás en el tránsito de Asunción. Es alta, calienta en los embotellamientos y gasta más que cualquiera de las chicas.',
            '**Antes de decidir,** averiguá qué taller la atiende en tu zona y cuánto tarda en llegar un repuesto. Si viajás lejos, eso importa tanto como el precio. Preguntá también el costo del seguro.',
        ],
        'updated' => '2026-12-23',
    ],
    'tvs/raider-125' => [
        'intro'   => [
            'La Raider 125 es una de las 125 con más potencia de esta lista. Tiene refrigeración por aire y una altura de asiento intermedia, más alta que la de las scooters y más baja que la de las enduro.',
            'Se vende como una moto urbana con aspecto deportivo. Cuesta más que una 150 básica, así que la comparación honesta es otra: qué valorás más, si el equipamiento y el diseño o los centímetros cúbicos. Si la querés para delivery, preguntá por el portaequipaje y por la carga máxima antes de decidir.',
        ],
        'paraQuien' => [
            '**Te sirve si** querés una 125 con buena respuesta para la ciudad, y te importa el diseño.',
            '**No tanto si** buscás la herramienta más barata para trabajar. Por menos plata, la HLX 150 de la misma marca tiene más cilindrada y está hecha para eso.',
        ],
        'updated' => '2026-12-23',
    ],
    'tvs/neo-nx-110' => [
        'intro'   => [
            'La Neo NX 110 es la motoneta de TVS: motor chico y formato fácil para subir y bajar muchas veces por día. Compite directamente con la Kenton Blitz 110 y con las Leopard de 110 y 125.',
            'Está entre las motos nuevas de menor precio publicado que pudimos confirmar. Para mandados, estudio o reparto liviano alcanza. Para ir cargado o con acompañante por ruta, no. Preguntá si en tu ciudad hay repuestos de TVS, además del service del distribuidor.',
        ],
        'paraQuien' => [
            '**Te sirve si** hacés trayectos cortos, subís y bajás muchas veces y querés gastar poco. También es una buena opción para compartir en la familia.',
            '**No tanto si** todos los días llevás a otra persona o hacés ruta. Un motor de 110 cc va muy exigido con dos adultos.',
            '**Compará con** la [Kenton Blitz 110](/motos/kenton/blitz-110): el precio es cercano, así que decidí por la garantía, el freno delantero y cuál tiene repuestos en tu ciudad.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/blitz-110' => [
        'intro'   => [
            'La Blitz 110 es la motoneta de entrada de Kenton y la moto 0 km de menor precio que pudimos confirmar. Es liviana, fácil de manejar y con un gasto de mantenimiento bajo.',
            'Kenton publica más de una versión y el precio cambia según el equipamiento, por eso vas a ver varios valores. Preguntá qué trae cada una antes de comparar con otra marca. Es una buena primera moto para barrio y ciudad. Si vas a llevar peso o hacer ruta, mirá una de 150.',
        ],
        'paraQuien' => [
            '**Te sirve si** es tu primera moto, andás por el barrio o la ciudad y querés la cuota o el gasto más bajo posible.',
            '**No tanto si** hacés delivery muchas horas o llevás acompañante siempre.',
            '**Compará con** la [TVS Neo NX 110](/motos/tvs/neo-nx-110) y con la Fusion 125 de la misma marca, que por una diferencia chica te da más motor.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/bravo-125' => [
        'intro'   => [
            'La Bravo 125 es una scooter automática: sin embrague ni cambios, con freno a disco adelante y tambor atrás. Tiene un tanque grande para ser scooter, así que rinde más entre cargas que otras de su tipo.',
            'Sirve para quien quiere viajar cómodo en el tránsito, con los pies apoyados y espacio para llevar cosas. El precio que muestra la marca cambió desde nuestra consulta anterior, por eso no lo publicamos: pedilo en Kenton. Como toda automática, usa correa y variador, que se cambian según el manual.',
        ],
        'paraQuien' => [
            '**Te sirve si** pasás mucho tiempo en el tránsito y te cansa el embrague, o si querés llevar bolsas entre los pies.',
            '**No tanto si** vivís sobre calle de tierra con pozos: una scooter tiene menos recorrido de suspensión que una enduro o una de calle.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/classic-125' => [
        'intro'   => [
            'La Classic 125 es de las motos de calle más baratas con precio publicado. Es liviana, tiene arranque eléctrico, frenos a tambor en las dos ruedas y un motor a varillas, un diseño simple que cualquier taller conoce.',
            'Es una opción para trabajar o estudiar gastando poco. Lo que hay que aceptar es una frenada básica y un tanque más chico que el de la GL. Por poca diferencia de precio, la GL 150 te da más motor y más tanque: vale la pena mirar las dos fichas juntas.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/classic-150' => [
        'intro'   => [
            'La Classic 150 lleva la idea de la Classic 125 a un motor más grande. Mantiene la refrigeración por aire y suma arranque eléctrico y a pedal, que te saca del apuro cuando la batería se queda sin carga.',
            'Es una moto utilitaria, para ir y volver todos los días sin vueltas. No pudimos confirmar el precio publicado en la última consulta, así que pedilo al comercio y comparalo con el de la GL 150, que apunta al mismo uso.',
        ],
        'paraQuien' => [
            '**Te sirve si** querés una 150 simple para el trabajo y valorás tener pedal además del arranque eléctrico.',
            '**No tanto si** hacés muchos kilómetros de ruta por semana o querés un equipamiento más moderno. Dentro de Kenton, para eso está la línea GTR.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/dkr-150' => [
        'intro'   => [
            'La DKR 150 es una enduro para calle y tierra, con freno a disco adelante, tambor atrás y rueda delantera grande. Es la más equipada de las enduro de 150 cc de Kenton y también la de mayor precio entre ellas.',
            'Conviene si vivés en una zona de tierra o empedrado y también usás asfalto. Si tu uso es sólo ciudad, estás pagando suspensión y altura que no vas a aprovechar. Compará con la Skua, que es más barata pero con dos frenos a tambor, y con la Shark, que queda en el medio.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/dkr-200' => [
        'intro'   => [
            'La DKR 200 es la enduro más potente de las Kenton que pudimos comparar, y tiene freno a disco en las dos ruedas. En tierra y bajando cargado, eso se nota.',
            'La diferencia de precio con la DKR 150 es chica para lo que suma en motor y frenos, así que si dudás entre las dos, probá ambas. El mayor motor también gasta más nafta. Antes de comprar, confirmá en tu municipalidad que tu registro te habilita para esta cilindrada.',
        ],
        'paraQuien' => [
            '**Te sirve si** hacés tierra y ruta en el mismo día, llevás peso o bajás pendientes largas donde los frenos trabajan mucho.',
            '**No tanto si** recién empezás. Una 150 más liviana te va a enseñar mejor y con menos sustos.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/gl-125' => [
        'intro'   => [
            'La GL 125 es la versión chica de la GL, la línea de trabajo de Kenton. Es una moto de calle sencilla, de las que se ven en repartos, obras y oficinas.',
            'La diferencia de precio con la GL 150 es pequeña. La 125 tiene sentido si buscás el menor gasto posible y andás solo y por ciudad. Si llevás acompañante o carga, la 150 va más descansada. Preguntá en el comercio qué cambia entre las dos además del motor, porque el equipamiento también varía.',
        ],
        'paraQuien' => [
            '**Te sirve si** andás solo, en ciudad, y buscás una moto de trabajo con bajo gasto.',
            '**No tanto si** cargás mercadería o vas con acompañante: por poca plata más, la GL 150 trabaja más descansada y tiene la misma lógica de repuestos.',
            '**Compará con** la [Classic 125](/motos/kenton/classic-125), que tiene un precio publicado parecido y la misma cilindrada. Sentate en las dos y fijate cuál te queda más cómoda.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/gl-150' => [
        'intro'   => [
            'La GL 150 es la utilitaria por excelencia: motor de 150 cc, caja de cinco marchas, tanque grande y poco peso. Es una moto pensada para trabajar, y su precio la pone entre las 150 más accesibles.',
            'Los dos frenos son a tambor. Son simples y baratos de mantener, pero con carga y lluvia tenés que frenar con más anticipación. La GL 150 Pro, que cuesta apenas un poco más, publica en su ficha arranque eléctrico y también a pedal.',
        ],
        'paraQuien' => [
            '**Te sirve si** buscás una moto simple para trabajar todos los días y querés cuidar el presupuesto.',
            '**No tanto si** querés freno a disco adelante. En ese caso mirá la GTR 150 LTD.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/gl-150-pro' => [
        'intro'   => [
            'La GL 150 Pro parte de la misma base que la GL 150: motor a varillas con carburador, tanque grande y frenos a tambor. La ficha publica arranque eléctrico y también a pedal, y un asiento bajo que ayuda a apoyar bien los pies.',
            'Es una moto para usar todos los días, con repuestos fáciles y mecánica que cualquier taller conoce. La diferencia con la GL común es chica, así que miralas juntas en el salón y elegí por comodidad. Si querés disco adelante, tenés que subir a la GTR 150 LTD.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/gtr-150' => [
        'intro'   => [
            'La GTR 150 es la Kenton de calle con aspecto más deportivo. Pesa más que la GL, tiene arranque eléctrico y un tanque de buen tamaño, pero en su versión común mantiene los frenos a tambor.',
            'Es para quien quiere una moto con más presencia sin pasar a una cilindrada mayor. Si la diferencia de presupuesto te lo permite, compará con la GTR 150 LTD: cuesta un poco más y agrega freno a disco adelante y un tanque más grande, dos cosas que se usan todos los días.',
        ],
        'paraQuien' => [
            '**Te sirve si** querés una moto de calle con más presencia y no te preocupa tener tambor adelante.',
            '**No tanto si** la usás para repartir: la GL es más liviana y más barata.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/gtr-150-ltd' => [
        'intro'   => [
            'La GTR 150 LTD toma la GTR 150 y mejora dos puntos importantes: freno a disco adelante y un tanque más grande. El motor rinde lo mismo, así que no esperes más velocidad.',
            'Si hacés muchos kilómetros por semana, o manejás seguido con lluvia, la diferencia de precio con la versión común se justifica. Es también la más pesada de las dos por poco. Para trabajo con carga, una GL sigue siendo más práctica y más barata.',
        ],
        'paraQuien' => [
            '**Te sirve si** hacés ciudad y algo de ruta, y querés frenar mejor sin pasar a una 200. El tanque más grande también ayuda si vivís lejos de una estación.',
            '**No tanto si** sólo hacés trayectos cortos. Ahí la GTR común o una GL cumplen igual.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/gtr-200-ltd' => [
        'intro'   => [
            'La GTR 200 LTD es el paso siguiente para quien viene de una 150 y quiere más respuesta en ruta y con acompañante, sin cambiar de tipo de moto.',
            'Por precio queda cerca de las enduro de 200 cc de la misma marca, pero es una moto de asfalto. Compará con la Stratta 200, que cuesta más. Con una 200 también pueden subir el consumo y el seguro, así que hacé la cuenta mensual antes de firmar, y confirmá que tu registro te habilita.',
        ],
        'paraQuien' => [
            '**Te sirve si** viajás por asfalto con acompañante y la 150 ya te quedó chica. Más motor significa pasar un camión con más margen.',
            '**No tanto si** la querés para tierra: por casi el mismo precio tenés la Shark 200, que está hecha para eso. Tampoco si es sólo para el centro, donde no vas a aprovechar la diferencia.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/quick-125' => [
        'intro'   => [
            'La Quick 125 es una scooter automática con ruedas chicas y asiento bajo, fácil para quien recién empieza o no llega cómodo a una moto de calle. Tiene freno a disco adelante y tambor atrás.',
            'Las ruedas chicas la hacen ágil en el tránsito, pero sienten más los pozos y el empedrado. No encontramos un precio publicado vigente. Si buscás una automática de Kenton con más motor, compará con la Road Power 170; también está la Bravo 125, que publica un tanque grande para su tipo.',
        ],
        'paraQuien' => [
            '**Te sirve si** tu recorrido es corto y urbano, y buscás una automática baja y fácil de estacionar.',
            '**No tanto si** hacés avenidas rápidas o ruta todos los días: las ruedas chicas dan menos estabilidad a velocidad.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/road-power-170' => [
        'intro'   => [
            'La Road Power 170 es la scooter más potente de las Kenton que pudimos comparar. Es automática, con disco adelante y tambor atrás, y cubiertas anchas que dan buen apoyo en el asfalto.',
            'Va bien para quien hace avenidas y tramos de ruta y no quiere usar embrague. El punto flojo es el tanque, chico para su motor: calculá las cargas si viajás lejos. El asiento bajo ayuda en el tránsito. Preguntá cuánto cuesta el cambio de correa y rodillos, que es su service más importante.',
        ],
        'paraQuien' => [
            '**Te sirve si** querés una automática que no se quede sin fuerza en subidas o con acompañante.',
            '**No tanto si** tu prioridad es cargar nafta pocas veces.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/shark-150' => [
        'intro'   => [
            'La Shark 150 es una enduro liviana, con caja de cinco marchas, freno a disco adelante y rueda delantera grande. Pesa menos que la DKR y la Skua, algo que se agradece en arena y barro.',
            'El asiento es alto: si medís menos que el promedio, sentate antes de decidir. Por precio queda entre la Skua, que tiene dos frenos a tambor, y la DKR 150. Para tierra todos los días, es una de las opciones más equilibradas de la marca.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/shark-200' => [
        'intro'   => [
            'La Shark 200 mantiene el formato de la 150, con el mismo asiento alto, disco adelante y tambor atrás, y le suma motor. La diferencia de precio entre las dos es chica.',
            'Sirve si vas cargado, con acompañante o en subidas de tierra. Si querés disco también atrás y más potencia, el paso siguiente es la DKR 200. Tiene arranque eléctrico y a pedal, una ventaja si salís al campo y te quedás sin batería lejos de casa.',
        ],
        'paraQuien' => [
            '**Te sirve si** vivís en zona rural, usás la moto con carga y te alcanza con un disco adelante.',
            '**No tanto si** casi todo tu camino es asfalto: una de calle de 200 cc es más baja, más estable y más cómoda para el acompañante.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/skua-150' => [
        'intro'   => [
            'La Skua 150 es la enduro más barata de Kenton con precio publicado. Tiene una rueda delantera muy grande, buena para pasar pozos, y un asiento muy alto, incluso más que el de la Shark.',
            'Para bajar el precio usa frenos a tambor en las dos ruedas. En tierra, a poca velocidad, alcanzan; en asfalto con carga, frená con anticipación. Es simple, con carburador y refrigeración por aire. Si la altura te complica, probá la Shark o una moto de calle.',
        ],
        'updated' => '2026-12-23',
    ],
    'kenton/stratta-200' => [
        'intro'   => [
            'La Stratta 200 es la moto de calle más cara y equipada de las Kenton que pudimos comparar: freno a disco adelante y atrás, asiento bajo y un tanque de buen tamaño.',
            'Es también más pesada que las de 150, lo que en la ruta da aplomo y en el garaje se siente. Es para quien quiere quedarse en la marca pero salir de lo utilitario. Compará con la GTR 200 LTD, que cuesta menos, y mirá si los frenos y la terminación justifican la diferencia para vos.',
        ],
        'updated' => '2026-12-23',
    ],
    'leopard/hb-125-grand-tour' => [
        'intro'   => [
            'La HB 125 Grand Tour es una motoneta con freno a disco adelante, algo que no todas las de su tipo traen. Tiene arranque eléctrico y a pedal y pesa poco.',
            'El tanque es chico, como en casi todas las motonetas: para reparto de muchas horas vas a cargar seguido. Con un motor algo más grande que la HB1 110, se defiende mejor con acompañante. No encontramos un precio publicado que pudiéramos confirmar; pedilo en un comercio de la marca.',
        ],
        'paraQuien' => [
            '**Te sirve si** querés una motoneta con mejor freno delantero y llevás a alguien de vez en cuando.',
            '**No tanto si** hacés ruta: es para ciudad.',
        ],
        'updated' => '2026-12-23',
    ],
    'leopard/hb1-110' => [
        'intro'   => [
            'La HB1 110 es la motoneta de entrada de Leopard. Tiene freno a disco adelante y tambor atrás, arranque eléctrico y a pedal, y es de las más livianas de esta comparación.',
            'Para ciudad, estudio y mandados alcanza bien, y el poco peso la hace fácil para quien está aprendiendo. Si vas a llevar acompañante seguido, mirá la HB 125 Grand Tour, que es casi igual pero con más motor. No encontramos un precio publicado que pudiéramos confirmar.',
        ],
        'paraQuien' => [
            '**Te sirve si** buscás algo liviano para la ciudad o para empezar a manejar con cambios sin embrague manual.',
            '**No tanto si** cargás peso todos los días.',
        ],
        'updated' => '2026-12-23',
    ],
    'leopard/ht-150-ba' => [
        'intro'   => [
            'La HT 150 BA es la moto de calle de trabajo de Leopard. Motor de cuatro tiempos refrigerado por aire, arranque eléctrico y a pedal, y un tanque de tamaño normal para una 150.',
            'Compite con la Kenton GL 150 y con la Star 150, que apuntan al mismo uso. No encontramos un precio publicado que pudiéramos confirmar, así que pedí el contado y el plan en cuotas y comparalos con esas dos. Preguntá también por la disponibilidad de repuestos en tu ciudad.',
        ],
        'paraQuien' => [
            '**Te sirve si** querés una 150 utilitaria y tenés un comercio de la marca cerca para el service.',
            '**No tanto si** en tu ciudad nadie trabaja con repuestos de Leopard. Llamá antes a dos casas: en una moto de trabajo, un día parado cuesta más que la diferencia de precio.',
        ],
        'updated' => '2026-12-23',
    ],
    'leopard/ht-200-ba' => [
        'intro'   => [
            'La HT 200 BA suma cilindrada y freno a disco adelante a la receta de la HT 150. Tiene caja de cinco cambios, arranque eléctrico y refrigeración por aire.',
            'La potencia que publica la marca es parecida a la de varias motos de 150 cc, así que no la elijas esperando velocidad: la ventaja de más cilindrada está en la fuerza a bajas vueltas y con carga. No encontramos un precio publicado que pudiéramos confirmar. Pedilo y comparalo con la GTR 200 LTD de Kenton.',
        ],
        'paraQuien' => [
            '**Te sirve si** llevás carga o acompañante y preferís una moto que no haya que llevar siempre a altas vueltas.',
            '**No tanto si** viajás lejos sin parar: el tanque es más chico que el de la HT 150.',
        ],
        'updated' => '2026-12-23',
    ],
    'taiga/tl200-rally' => [
        'intro'   => [
            'La TL200 Rally es una enduro de 200 cc con freno a disco en las dos ruedas, caja de cinco cambios y arranque eléctrico y a pedal. Es un equipamiento completo para tierra y ruta.',
            'Compite con la Kenton DKR 200, que también tiene doble disco. No publicamos precio porque no pudimos volver a confirmarlo en la página del comercio. Cuando lo pidas, preguntá también por el service y los repuestos en tu zona: en una moto que va a la tierra, los vas a necesitar.',
        ],
        'paraQuien' => [
            '**Te sirve si** hacés campo, caminos vecinales y ruta, y querés doble disco sin pasar a una moto de otra categoría de precio.',
            '**No tanto si** usás la moto sólo en la ciudad: vas a pagar altura y suspensión que no aprovechás.',
        ],
        'updated' => '2026-12-23',
    ],
];
