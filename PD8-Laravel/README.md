# Qué hice?
Para la Octava PD decidí trabajar en laravel para probar algo nuevo, utilizando como base todo lo que ya habia hecho en las entregas anteriores pero implementando las herramientas de lavender.
Antes con java y jdbc las consultas de datos eran con instrucciones sql, con lavender usé eloquent para trabajar con los registros de la base de datos mediante objetos. También hice una interfaz web para poder utilizar de una forma más accesible porque antes tenia que hacer todo desde la consola 
# Video
[Ver video explicativo de la PD8](https://drive.google.com/drive/folders/1betIswRKq9Ms6CxaI5SCcpRc1IAr_C_1?usp=sharing)
# Abstracciones
Al solamente cambiar de java a php, las abstracciones siguen siendo las mismas que en las entregas pasadas, lo que cambió fue la forma de relacionar y representar las entidades con las herramientas de laravel,
Stand: espacio para ser reservdado
Editorial: cliente 
Reservación: Relaciona editorial con un stand, establece costo y fecha limite
Pago: Abono para cubrir una reservación
# Porque laravel?
Decidí usar laravel para conocer otra forma de desarrollar sistemas y aprovechar que es un framework con el que trabaja el profe
Para este proyecto, Eloquent seria lo equivalente a la Hibernate de java, ya que ambos permiten relacionar objetos con registros de una base de datos.
# Organización del programa
Seguí con el patrón MVC y los servicios para separar las resposabilidades del sistema
Modelos: Representan indentidades y su relacion con las bases de datos
Vista: Presenta la informacion y permite que el usuario inteactue con el programa.
Contrlador: recibe las solititudes y coordina las operaciones
Servicios: Contienen las validaciones, calculos y reglas de negocio.
Migraciones: Definen la estructura de la base de datos
Rutas: Indican que operacion se debe realizar dependiendo de la solicitud que reciban
Al mantener esta orgnaizacion se evita que una sola clase tenga todas las operaciones. También ayuda a que en un futuro se puedan hacer cambios sin afectar otras pertes del programa.
# Funcionamiento del programa
Permite administrar stands, editoriales, reservaciones y pagos desde una interfaz web.
Se pueden registrar, consultar y modificar y eliminar registros. También se pueden consultar pagos realizados durante los meses, pagos de reservación, listas de reservaciones liquidadas, pendients y vencidas.
También se mantienen las validaciones para evitar pagos suepriroes al saldo pendiente, cantidades invalidas y pagos fuera del pazo establecido.
# Base de datos
Seguí utlizando SQLite para trabajr con una base de datos local sin instalar ni configurar un servidor adicional.
La estructura de tablas se genera con migraciones de Laravel. Estas sirven para establecer relaciones y claves foraneas entre entidades.
Para esta entrega usé una base de datos indepentiende por lo que no se modifican los datos de las anteriores.