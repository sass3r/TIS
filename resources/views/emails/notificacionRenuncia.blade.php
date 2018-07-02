<strong>SAT | Sistema asignador de tribunales</strong>
<br/>
<br/>
Estimado(a): {{$nombreResponsable}} <br/>
Le informamos que el proyecto: <br/>
{{$nombreProyecto}} <br/>
Que corresponde al estudiante: {{$nombreEstudiante}} <br/>
Ha renunciado el tribunal:
<ul>
@foreach ($profesional as $prof)
<li>{{$prof["nombre"] . " " . $prof["apellido_paterno"] . " " . $prof["apellido_materno"]}}</li>
@endforeach
</ul>
<br/>
Usted recibe este mensaje porque está registrado como responsable de notificación de asignaciones a
proyectos finales de grado.
<br/>
<br/>
<strong>© 2018 SAT | Sistema asignador de tribunales a proyectos finales de grado UMSS | fcyt</strong>

