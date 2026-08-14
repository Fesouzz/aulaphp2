<?php


include (__DIR__ . "/../../vendor/autoload.php");

use App\model\aluno;

$aluno = new aluno();

var_dump($aluno);

header("Location: http://localhost:9898/view/alunoview.php");