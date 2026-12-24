<?php
/**
 * Brand hub pages, /motos/{marca} — the editorial half. The facts (name,
 * distributor, models) live in content/catalogo.php (phase R1); this file adds
 * only words. Written by B1a/B1b, each inside its own /* == B1x == *\/ block.
 *
 * Key: the brand slug, exactly as in content/catalogo.php 'marcas'.
 *
 *   title        ?string  <title> override; default "Motos {Marca} en Paraguay"
 *   description  ?string  meta description, 120–160 chars, unique site-wide;
 *                          default built from the brand and its models
 *   intro        blocks   paragraphs under the H1 (lib/render.php render_blocks():
 *                          strings with [link](/ruta) and **bold**, lists,
 *                          ['fact' => hecho], ['verify' => …])
 *   sections     array    [['h2' => …, 'id' => ?, 'body' => blocks], …]
 *   faq          array    [['q' => …, 'a' => …], …] — real questions only → FAQPage
 *   updated      string   YYYY-MM-DD, the sitemap lastmod
 *
 * Gate (PLAN §2.3): >= 300 rendered words AND the catalogue's distributor with
 * a source. The list of models is generated and does not count as words.
 */

declare(strict_types=1);

return [
    'kenton' => [
        'intro'    => [
            'Kenton es la marca con más modelos y más precios publicados de nuestro catálogo. Va desde motonetas de 110 cc hasta cuatriciclos 4x4 y motocarros de carga, y la mayoría de sus fichas son públicas, lo que hace fácil comparar antes de ir al comercio.',
            'Abajo tenés la lista completa con el precio 0 km publicado, su fuente y la fecha. Entrá a cada modelo para ver la ficha técnica.',
        ],
        'sections' => [
            ['h2' => 'Cómo elegir una Kenton', 'id' => 'como-elegir-una-kenton', 'body' => [
            'La línea se entiende mejor por uso que por nombre:',
            ['list' => [
                '**Para gastar lo menos posible:** las motonetas [Blitz 110](/motos/kenton/blitz-110) y Fusion, y la [Classic 125](/motos/kenton/classic-125).',
                '**Para trabajar todos los días:** la [GL 150](/motos/kenton/gl-150) y la [GL 150 Pro](/motos/kenton/gl-150-pro), con tanque grande y mecánica simple.',
                '**Para calle con más presencia:** la [GTR 150](/motos/kenton/gtr-150), la [GTR 150 LTD](/motos/kenton/gtr-150-ltd) con disco adelante y la [Stratta 200](/motos/kenton/stratta-200).',
                '**Para tierra y empedrado:** [Skua 150](/motos/kenton/skua-150), [Shark 150](/motos/kenton/shark-150) y [DKR 200](/motos/kenton/dkr-200), de menor a mayor precio.',
                '**Sin cambios:** las scooters [Bravo 125](/motos/kenton/bravo-125), Quick 125 y [Road Power 170](/motos/kenton/road-power-170).',
                '**Para carga y campo:** los [motocarros Transporter](/guias/precio-de-motocarros-en-paraguay) y los [cuatriciclos Quest y Volkano](/guias/precio-de-cuatriciclos-en-paraguay).',
            ]],
            ]],
            ['h2' => 'En qué fijarte al comparar', 'id' => 'en-que-fijarte-al-comparar', 'body' => [
            'Entre dos Kenton parecidas, casi siempre cambia el freno. Varias traen tambor en las dos ruedas y otras disco adelante; muy pocas, disco en ambas. Si manejás con lluvia o con carga, es lo primero que conviene mirar.',
            'También hay modelos con versiones: el mismo nombre puede tener dos o tres precios según llantas, arranque o terminación. Pedí que te digan qué versión te están cotizando.',
            ]],
            ['h2' => 'Repuestos y service', 'id' => 'repuestos-y-service', 'body' => [
            'Preguntá en dos casas de repuestos de tu ciudad por el kit de transmisión, las cintas o pastillas de freno y los filtros del modelo que elegiste. Pedí la lista de talleres autorizados y qué services exige la garantía, por escrito.',
            ]],
        ],
        'updated'  => '2026-12-23',
    ],
    'honda' => [
        'intro'    => [
            'Honda vende en Paraguay desde automáticas de ciudad hasta motos de viaje de gran cilindrada. En esta página reunimos los modelos con algún dato publicado que pudimos confirmar en una fuente local.',
            'La marca no publica todos los precios en su sitio. Los que ves abajo vienen de comercios que sí lo hacen, con su nombre y la fecha.',
        ],
        'sections' => [
            ['h2' => 'Qué Honda te conviene', 'id' => 'que-honda-te-conviene', 'body' => [
            ['list' => [
                '**Para aprender o moverte en la ciudad:** la [Navi 110](/motos/honda/navi-110), automática y sin embrague. La Wave es la alternativa si preferís una motoneta con cambios.',
                '**Para calle y trabajo:** la CB1 125, una moto simple de uso diario.',
                '**Para tierra y ruta:** las XR. La 150 y la 190 son las medianas, y la [XR 250 Tornado](/motos/honda/xr-250-tornado) es la que más motor tiene de las tres.',
                '**Para viajar o como segunda moto:** la NX500 y la X-ADV 750, de otra categoría y otro presupuesto.',
            ]],
            ]],
            ['h2' => 'Por qué cuestan más y cuándo vale la pena', 'id' => 'por-que-cuestan-mas-y-cuando-vale-la-pena', 'body' => [
            'Una Honda de 125 o 150 cc suele tener un precio publicado bastante más alto que una moto de cilindrada parecida de las marcas más económicas. Antes de pagar esa diferencia, mirá qué cambia en la ficha, qué cubre la garantía y a cuánto se ofrece ese modelo usado. Tiene más sentido si pensás tenerla varios años. Si la necesitás sólo para trabajar y el presupuesto manda, compará con la [lista de motos más baratas](/guias/motos-baratas-en-paraguay).',
            ]],
            ['h2' => 'Si buscás una Honda usada', 'id' => 'si-buscas-una-honda-usada', 'body' => [
            'En los clasificados también hay avisos falsos. Desconfiá de un precio muy por debajo del resto y no mandes seña sin ver la moto. Compará los números de chasis y motor con los papeles y llevá el [checklist para revisar una usada](/guias/que-revisar-antes-de-comprar-una-moto-usada).',
            'Preguntá también si los repuestos que le pusieron son originales. En modelos con muchos años en la calle hay de todo, y se nota en la duración.',
            ]],
            ['h2' => 'Repuestos y service', 'id' => 'repuestos-y-service', 'body' => [
            'Para las motos más vendidas hay repuestos originales y alternativos. En las importadas de mayor cilindrada, preguntá antes cuánto tarda en llegar una pieza y qué taller las atiende en tu zona.',
            ]],
        ],
        'updated'  => '2026-12-23',
    ],
    'yamaha' => [
        'intro'    => [
            'Yamaha tiene en Paraguay una línea que va de las motos chicas de calle a las naked grandes. Los precios que ves abajo son los que publica el comercio indicado en cada fila, y las motos de mayor cilindrada se publican en dólares.',
            'Sólo listamos modelos con datos que pudimos volver a confirmar en la página de la fuente.',
        ],
        'sections' => [
            ['h2' => 'Qué Yamaha te conviene', 'id' => 'que-yamaha-te-conviene', 'body' => [
            ['list' => [
                '**Ciudad con poco gasto:** la [YC-Z 110](/motos/yamaha/yc-z-110), la de calle más accesible de la marca.',
                '**Uso diario y trabajo:** la [YBR 125Z](/motos/yamaha/ybr-125z), con arranque eléctrico y un tanque grande para su cilindrada.',
                '**Tierra y ruta:** las XTZ. La 125 para empezar y la [XTZ 150](/motos/yamaha/xtz-150) si vas más lejos o con carga.',
                '**Moto grande:** la MT-09 y las otras MT, para quien ya tiene experiencia.',
            ]],
            ]],
            ['h2' => 'Cómo compararla con otras marcas', 'id' => 'como-compararla-con-otras-marcas', 'body' => [
            'Por el precio de una Yamaha de 125 cc podés comprar una de 150 o hasta de 200 cc de una marca más económica. Ninguna de las dos decisiones está mal. Con la segunda tenés más motor por menos plata; con la primera, pagás la marca. Mirá en los avisos a cuánto se ofrecen las dos usadas, porque eso también es parte del costo.',
            'Para decidir, poné lado a lado tres cosas: precio final con papeles, costo del kit de transmisión y del juego de frenos, y distancia al taller autorizado más cercano.',
            ]],
            ['h2' => 'Ojo con el nombre del modelo', 'id' => 'ojo-con-el-nombre-del-modelo', 'body' => [
            'En Yamaha una letra cambia la moto. Una YBR 125 vieja, una 125E y una 125Z no son iguales, y los repuestos pueden no servir de una a otra. Si comprás usada, mirá el modelo exacto y el año en los papeles, no en el plástico.',
            ]],
            ['h2' => 'Precios en dólares', 'id' => 'precios-en-dolares', 'body' => [
            'Cuando el precio está en dólares, preguntá a qué cotización te lo toman y hasta cuándo te lo respetan. Pedí el total en guaraníes por escrito, con la inscripción incluida, antes de dejar una seña en el comercio.',
            ]],
        ],
        'updated'  => '2026-12-23',
    ],
    'star' => [
        'intro'    => [
            'Star es una marca de motos económicas con una línea amplia: motonetas, scooters, motos de calle y enduro. En su sitio publica las fichas técnicas de los modelos, que es de donde salen los datos de esta página.',
            'No mostramos precios porque no pudimos confirmarlos en la página de la fuente. Pedilos en un comercio de la marca y compará con las [motos más baratas con precio publicado](/guias/motos-baratas-en-paraguay).',
        ],
        'sections' => [
            ['h2' => 'Qué Star te conviene', 'id' => 'que-star-te-conviene', 'body' => [
            ['list' => [
                '**Mandados y barrio:** la [Dax 110](/motos/star/dax-110) y la Dax A 110, dos motonetas simples.',
                '**Automática:** las scooters Genius 125, Magic 125 y A1 110, sin embrague ni cambios.',
                '**Trabajo y calle:** la Star 125, la Star 150 y la Star 200, motos de línea clásica.',
                '**Tierra y empedrado:** la [SMX 150](/motos/star/smx-150) y la XVR 200.',
            ]],
            ]],
            ['h2' => 'Qué revisar en una moto económica', 'id' => 'que-revisar-en-una-moto-economica', 'body' => [
            'En este segmento las diferencias están en los detalles. Mirá estas cuatro cosas en el salón:',
            ['list' => [
                '**Frenos:** si tiene disco adelante o tambor en las dos ruedas.',
                '**Arranque:** que tenga pedal además del eléctrico, por si la batería falla.',
                '**Terminación:** soldaduras, pintura, ajuste de los plásticos y cables bien sujetos.',
                '**Garantía:** cuánto dura, qué cubre y en qué taller se hacen los services.',
            ]],
            ]],
            ['h2' => 'Los primeros meses', 'id' => 'los-primeros-meses', 'body' => [
            'Una moto económica bien cuidada dura. Respetá el primer cambio de aceite, que se hace antes que los demás, y volvé a ajustar tornillos y [cadena](/guias/como-tensar-la-cadena-de-la-moto) después de las primeras semanas, porque se asientan. No la lleves a fondo mientras está nueva.',
            ]],
            ['h2' => 'Repuestos', 'id' => 'repuestos', 'body' => [
            'Antes de firmar, llamá a dos casas de repuestos de tu ciudad y preguntá por cintas de freno, kit de transmisión y cable de embrague del modelo exacto. Si los tienen en stock, es buena señal: hay muchas en la calle.',
            ]],
        ],
        'updated'  => '2026-12-23',
    ],
    'suzuki' => [
        'intro'    => [
            'Suzuki volvió a tener presencia oficial en Paraguay de la mano de Chacomer. Su línea local combina motos de calle de 150 y 250 cc con las V-Strom de viaje y la DR 650, una doble propósito grande.',
            'La marca publica precios en su sitio, varios de ellos en dólares. Sólo mostramos los que pudimos confirmar en la última consulta.',
        ],
        'sections' => [
            ['h2' => 'Qué Suzuki te conviene', 'id' => 'que-suzuki-te-conviene', 'body' => [
            ['list' => [
                '**Ciudad:** la [Gixxer 150](/motos/suzuki/gixxer-150), una naked con arranque eléctrico y a pedal.',
                '**Ciudad y ruta:** la [Gixxer 250](/motos/suzuki/gixxer-250), con seis marchas y refrigeración por aceite.',
                '**Viajes por asfalto y ripio:** la [V-Strom 250](/motos/suzuki/v-strom-250), la más accesible de la familia de viaje.',
                '**Tierra y viajes largos:** la [DR 650](/motos/suzuki/dr-650), simple y con mucha fuerza.',
            ]],
            ]],
            ['h2' => 'Gixxer 150 o 250', 'id' => 'gixxer-150-o-250', 'body' => [
            'Las dos comparten estilo y tamaño de tanque. La 150 alcanza para la ciudad y gasta menos. La 250 tiene sentido si hacés ruta seguido o llevás acompañante, porque va más descansada a la misma velocidad. Si es tu primera moto, empezá por la 150.',
            ]],
            ['h2' => 'V-Strom 250 o DR 650', 'id' => 'v-strom-250-o-dr-650', 'body' => [
            'Parecen para lo mismo, pero no. La V-Strom es cómoda en asfalto, con más protección y un manejo tranquilo. La DR es alta, más ruda y mejor en tierra. Pensá dónde pasás la mayor parte de los kilómetros, no el viaje soñado.',
            ]],
            ['h2' => 'Antes de comprar', 'id' => 'antes-de-comprar', 'body' => [
            'Como el precio puede estar en dólares, pedí el total en guaraníes con papeles y hasta qué fecha vale. Preguntá también por tres repuestos concretos: pastillas de freno, filtro de aire y kit de transmisión. Si alguno se pide afuera, averiguá cuánto tarda.',
            'Para sumar seguro, nafta y mantenimiento, usá la guía de [cuánto cuesta mantener una moto](/guias/cuanto-cuesta-mantener-una-moto). En una moto de más de una cilindrada chica, esos gastos pesan casi tanto como la cuota.',
            ]],
        ],
        'updated'  => '2026-12-23',
    ],
    'tvs' => [
        'intro'    => [
            'TVS es una marca de la India que en Paraguay distribuye Chacomer. Su línea local se concentra en motos de calle de 110 a 225 cc, y es de las pocas en las que casi todos los modelos tienen precio publicado.',
            'Los precios de abajo son los que publica Chacomer, con la fecha en que los consultamos.',
        ],
        'sections' => [
            ['h2' => 'Qué TVS te conviene', 'id' => 'que-tvs-te-conviene', 'body' => [
            ['list' => [
                '**Motoneta barata:** la [Neo NX 110](/motos/tvs/neo-nx-110), para ciudad y trayectos cortos.',
                '**Trabajo:** la HLX 150 y su versión F, motos de calle utilitarias.',
                '**Calle con más diseño:** la Stryker 125 y la [Raider 125](/motos/tvs/raider-125), con más potencia que una 125 común.',
                '**Más motor:** la Apache RTR 160 y la Ronin 225, las dos más caras de la línea.',
            ]],
            ]],
            ['h2' => 'HLX, Stryker o Raider', 'id' => 'hlx-stryker-o-raider', 'body' => [
            'La HLX es para trabajar: más cilindrada por menos plata. La Stryker y la Raider son de 125 cc, pero cuestan más porque apuntan a otro público, con mejor equipamiento y aspecto. Si vas a hacer reparto, la HLX es la más lógica de las tres. Si es para ir a la facultad o a la oficina, sentate en las tres y elegí por comodidad.',
            ]],
            ['h2' => 'Contra quién compite', 'id' => 'contra-quien-compite', 'body' => [
            'En precio, la Neo NX 110 se cruza con la [Kenton Blitz 110](/motos/kenton/blitz-110), y la HLX 150 con la [Kenton GTR 150](/motos/kenton/gtr-150). Las dos marcas salen del mismo distribuidor, así que en un mismo local podés comparar ambas y pedir las dos cotizaciones.',
            ]],
            ['h2' => 'Antes de comprar', 'id' => 'antes-de-comprar', 'body' => [
            'Preguntá qué versión exacta te están cotizando, porque hay nombres casi iguales con precios distintos. Averiguá si en tu ciudad hay repuestos de TVS fuera del distribuidor, porque eso cambia mucho de una zona a otra.',
            'Si la vas a sacar en cuotas, sumá la entrega y todas las cuotas y compará con el contado, como explicamos en [cómo comprar una moto en cuotas](/guias/comprar-moto-en-cuotas-en-paraguay).',
            ]],
        ],
        'updated'  => '2026-12-23',
    ],
    'leopard' => [
        'intro'    => [
            'Leopard es una marca de motos económicas con motonetas y motos de calle de 110 a 200 cc. Sus fichas técnicas están publicadas y de ahí salen los datos de esta página.',
            'No encontramos precios publicados que pudiéramos confirmar. Pedí el contado y el plan en cuotas en el comercio, y comparalos con la [lista de precios de motos 0 km](/guias/precios-de-motos-0-km-en-paraguay).',
        ],
        'sections' => [
            ['h2' => 'Qué Leopard te conviene', 'id' => 'que-leopard-te-conviene', 'body' => [
            ['list' => [
                '**Ciudad y mandados:** la [HB1 110](/motos/leopard/hb1-110), motoneta liviana con freno a disco adelante.',
                '**Con acompañante:** la [HB 125 Grand Tour](/motos/leopard/hb-125-grand-tour), muy parecida pero con más motor.',
                '**Trabajo diario:** la [HT 150 BA](/motos/leopard/ht-150-ba), de calle y con arranque a pedal de respaldo.',
                '**Más fuerza con carga:** la [HT 200 BA](/motos/leopard/ht-200-ba), con disco adelante, y la KH 200.',
            ]],
            ]],
            ['h2' => 'Un punto a favor de las motonetas', 'id' => 'un-punto-a-favor-de-las-motonetas', 'body' => [
            'Las dos HB publican freno a disco adelante. En el segmento de las motonetas baratas muchas vienen con tambor en las dos ruedas, así que es una diferencia real cuando frenás de golpe en el tránsito. El tanque, en cambio, es chico: para reparto todo el día vas a parar a cargar seguido.',
            ]],
            ['h2' => 'Cómo comparar sin precio publicado', 'id' => 'como-comparar-sin-precio-publicado', 'body' => [
            'Cuando una marca no publica precios, el mismo modelo puede costar distinto en dos comercios. Hacé esto:',
            ['list' => [
                'Pedí el precio al contado, con inscripción y chapa, por escrito.',
                'Pedí el plan en cuotas completo y sumá el total.',
                'Preguntá en un segundo comercio por la misma versión.',
                'Compará con una moto de cilindrada igual que sí tenga precio publicado, como la [Kenton GL 150](/motos/kenton/gl-150).',
            ]],
            ]],
            ['h2' => 'Repuestos y garantía', 'id' => 'repuestos-y-garantia', 'body' => [
            'Preguntá cuánto dura la garantía, qué services exige y dónde se hacen. Llamá a una casa de repuestos de tu zona y pedí cintas de freno y kit de transmisión del modelo exacto. Si no los conocen, tenelo en cuenta antes de decidir.',
            ]],
        ],
        'updated'  => '2026-12-23',
    ],
];
