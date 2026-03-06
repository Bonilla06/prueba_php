<?php 
    $controlador = new controlador();
    $resultado = $controlador->index();


?>


<h1>Modulo de inicio</h1>


<table border="1">
    <thead>
        <tr>
            <th>id</th>
            <th>contrasena</th>
            <th>nombre</th>
            <th>apellido</th>
            <th>correo</th>
            <th>telefono</th>
            <th>direccion</th>
            <th>cedula</th>
            <th>acciones</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>Admin2026!</td>
            <td>Andrés</td>
            <td>Gómez</td>
            <td>andres.g@mail.com</td>
            <td>3001234567</td>
            <td>Calle 45 #12-30</td>
            <td>10102020</td>
            <td>
                <a href="?cargar=consultar">Consultar</a> | 
                <a href="?cargar=editar">Editar</a> | 
                <a href="?cargar=eliminar&id=1">Eliminar</a>
            </td>
        </tr>
        <tr>
            <td>2</td>
            <td>ClaveSec02</td>
            <td>Beatriz</td>
            <td>Luna</td>
            <td>b.luna@mail.com</td>
            <td>3109876543</td>
            <td>Carrera 10 #5-15</td>
            <td>20203030</td>
            <td>
                <a href="?cargar=consultar">Consultar</a> | 
                <a href="?cargar=editar">Editar</a> | 
                <a href="?cargar=eliminar&id=1">Eliminar</a>
            </td>
        </tr>
        <tr>
            <td>3</td>
            <td>Alpha789*</td>
            <td>Camilo</td>
            <td>Torres</td>
            <td>camilo.t@mail.com</td>
            <td>3154445566</td>
            <td>Avenida 80 #45A</td>
            <td>30304040</td>
            <td>
                <a href="?cargar=consultar">Consultar</a> | 
                <a href="?cargar=editar">Editar</a> | 
                <a href="?cargar=eliminar&id=1">Eliminar</a>
            </td>
        </tr>
        <tr>
            <td>4</td>
            <td>Delta_2024</td>
            <td>Daniela</td>
            <td>Rojas</td>
            <td>dani.r@mail.com</td>
            <td>3201112233</td>
            <td>Diagonal 23 #9-01</td>
            <td>40405050</td>
            <td>
                <a href="?cargar=consultar">Consultar</a> | 
                <a href="?cargar=editar">Editar</a> | 
                <a href="?cargar=eliminar&id=1">Eliminar</a>
            </td>
        </tr>
        <tr>
            <td>5</td>
            <td>Epsilon#5</td>
            <td>Esteban</td>
            <td>Quito</td>
            <td>equito@mail.com</td>
            <td>3008889900</td>
            <td>Transversal 5 #33-1</td>
            <td>50506060</td>
            <td>
                <a href="?cargar=consultar">Consultar</a> | 
                <a href="?cargar=editar">Editar</a> | 
                <a href="?cargar=eliminar&id=1">Eliminar</a>
            </td>
        </tr>
        <tr>
            <td>6</td>
            <td>Zeta_Pass</td>
            <td>Fabiola</td>
            <td>Méndez</td>
            <td>fabi.m@mail.com</td>
            <td>3116667788</td>
            <td>Calle Falsa 123</td>
            <td>60607070</td>
            <td>
                <a href="?cargar=consultar">Consultar</a> | 
                <a href="?cargar=editar">Editar</a> | 
                <a href="?cargar=eliminar&id=1">Eliminar</a>
            </td>
        </tr>
        <tr>
            <td>7</td>
            <td>Eta777!!</td>
            <td>Gabriel</td>
            <td>Soto</td>
            <td>g.soto@mail.com</td>
            <td>3182223344</td>
            <td>Manzana 4 Lote 12</td>
            <td>70708080</td>
            <td>
                <a href="?cargar=consultar">Consultar</a> | 
                <a href="?cargar=editar">Editar</a> | 
                <a href="?cargar=eliminar&id=1">Eliminar</a>
            </td>
        </tr>
        <tr>
            <td>8</td>
            <td>Theta.88</td>
            <td>Helena</td>
            <td>Paz</td>
            <td>hpaz@mail.com</td>
            <td>3125556677</td>
            <td>Vía Principal km 5</td>
            <td>80809090</td>
            <td>
                <a href="?cargar=consultar">Consultar</a> | 
                <a href="?cargar=editar">Editar</a> | 
                <a href="?cargar=eliminar&id=1">Eliminar</a>
            </td>
        </tr>
        <tr>
            <td>9</td>
            <td>Iota_99xx</td>
            <td>Iván</td>
            <td>Duque</td>
            <td>ivan.d@mail.com</td>
            <td>3013334455</td>
            <td>Calle 100 #15-20</td>
            <td>90900011</td>
            <td>
                <a href="?cargar=consultar">Consultar</a> | 
                <a href="?cargar=editar">Editar</a> | 
                <a href="?cargar=eliminar&id=1">Eliminar</a>
            </td>
        </tr>
        <tr>
            <td>10</td>
            <td>Kappa10!!</td>
            <td>Juliana</td>
            <td>Cortés</td>
            <td>j.cortes@mail.com</td>
            <td>3147778899</td>
            <td>Carrera 7 #72-10</td>
            <td>01011122</td>
            <td>
                <a href="?cargar=consultar">Consultar</a> | 
                <a href="?cargar=editar">Editar</a> | 
                <a href="?cargar=eliminar&id=1">Eliminar</a>
            </td>
        </tr>
    </tbody>
</table>
