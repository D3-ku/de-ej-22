<?php

class Curso{
    public $NombreCurso;
    public $Horas;
    public $Alumnos = [];

    public function MostrarCurso(){

        echo "Nombre del curso: " . $this->NombreCurso . "<br>";
        echo "Cantidad de horas: " . $this->Horas . "<br>";
        echo "Listado compreto de alumno: " . "<br>";

        foreach ($this->Alumnos as $alumno){
            echo "Nombre: " . $alumno->Nombre . "<br>";
            echo "Apellido: " . $alumno->Apellido . "<br>";
            echo "Documento" . $alumno->Documento . "<br>";
        }
    }

}