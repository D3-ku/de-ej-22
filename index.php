<?php

require_once "modelo/alumno.php";
require_once "modelo/curso.php";


    $a1 = new Alumno();
    $a1->Nombre = "pepe";
    $a1->Apellido = "gonzales";
    $a1->Documento = "210651";

    $a2 = new Alumno();
    $a2->Nombre = "Juan";
    $a2->Apellido = "Larea";
    $a2->Documento = "210651";

    $a3 = new Alumno();
    $a3->Nombre = "Luis";
    $a3->Apellido = "Acosta";
    $a3->Documento = "2106521";

    $c = new Curso();
    $c->NombreCurso = "Programacion PHP";
    $c->Horas = "15hs";
    $c->Alumnos[] = $a1;
    $c->Alumnos[] = $a2;
    $c->Alumnos[] = $a3;

    $c->MostrarCurso();