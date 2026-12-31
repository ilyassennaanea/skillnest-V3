<?php
require_once "classes/category.php";
$e= new category(1,"samir","twil o zwen");
$f= new category(2,"kaoutar","bogossa chwiya");
echo $e->getname() . " ",$e->getdesc();
 

