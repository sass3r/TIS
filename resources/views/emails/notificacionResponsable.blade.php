Estimado(a): {{$nombreResponsable}} <br/>
Le informamos que el proyecto {{$nombreProyecto}} <br/>
Que corresponde al estudiante: 
{{$nombreEstudiante}}
fue asignado a los tribunales:
<ul>
@foreach ($profesionales as $profesional)
<li>{{$profesional["nombre"] . " " . $profesional["apellido_paterno"] . " " . $profesional["apellido_materno"]}}</li>

@endforeach
</ul>
